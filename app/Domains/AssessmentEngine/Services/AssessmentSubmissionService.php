<?php

namespace App\Domains\AssessmentEngine\Services;

use App\Domains\AssessmentEngine\Actions\CalculateAnswerRiskScoreAction;
use App\Domains\AssessmentEngine\Data\CompletionStatus;
use App\Domains\AssessmentEngine\Data\QuestionType;
use App\Domains\AssessmentEngine\Data\SubmitAssessmentAnswerData;
use App\Domains\AssessmentEngine\Data\SubmitAssessmentSessionData;
use App\Domains\AssessmentEngine\Models\AssessmentAnswer;
use App\Domains\AssessmentEngine\Models\AssessmentOption;
use App\Domains\AssessmentEngine\Models\AssessmentQuestion;
use App\Domains\AssessmentEngine\Models\AssessmentSchedule;
use App\Domains\AssessmentEngine\Models\AssessmentSession;
use App\Domains\AssessmentEngine\Models\PatientAssessmentAssignment;
use App\Domains\Patients\Models\PatientProfile;
use App\Shared\Services\AbstractService;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class AssessmentSubmissionService extends AbstractService
{
    public function __construct(
        private CalculateAnswerRiskScoreAction $riskScoreCalculator,
    ) {}

    public function submit(PatientProfile $patient, SubmitAssessmentSessionData $data): AssessmentSession
    {
        return $this->transaction(function () use ($patient, $data): AssessmentSession {
            $assignment = PatientAssessmentAssignment::query()
                ->whereKey($data->assignmentId)
                ->where('patient_profile_id', $patient->id)
                ->where('is_active', true)
                ->firstOrFail();

            if ((int) $assignment->template_id !== $data->templateId) {
                throw ValidationException::withMessages([
                    'template_id' => ['Template does not match assignment.'],
                ]);
            }

            if ($data->scheduleId !== null) {
                AssessmentSchedule::query()
                    ->whereKey($data->scheduleId)
                    ->where('template_id', $data->templateId)
                    ->firstOrFail();
            }

            $template = $assignment->template()->with(['questions.options'])->firstOrFail();
            $questions = $template->questions->keyBy('id');

            $this->validateRequiredQuestions($questions, $data->answers);

            $session = AssessmentSession::query()->create([
                'organization_id' => $patient->organization_id,
                'patient_profile_id' => $patient->id,
                'template_id' => $template->id,
                'schedule_id' => $data->scheduleId,
                'patient_assessment_assignment_id' => $assignment->id,
                'session_date' => $data->sessionDate,
                'submitted_at' => now(),
                'completion_status' => CompletionStatus::Completed,
                'total_risk_score' => 0,
            ]);

            $totalRiskScore = 0;

            foreach ($data->answers as $answerData) {
                $totalRiskScore += $this->persistAnswer($session, $questions->get($answerData->questionId), $answerData);
            }

            $session->update(['total_risk_score' => $totalRiskScore]);

            return $session->fresh(['answers.option', 'answers.question', 'template', 'schedule']);
        });
    }

    /**
     * @param  Collection<int, AssessmentQuestion>  $questions
     * @param  list<SubmitAssessmentAnswerData>  $answers
     */
    private function validateRequiredQuestions(Collection $questions, array $answers): void
    {
        $answeredQuestionIds = collect($answers)->pluck('questionId')->unique();

        foreach ($questions as $question) {
            if ($question->is_required && ! $answeredQuestionIds->contains($question->id)) {
                throw ValidationException::withMessages([
                    'answers' => ["Question {$question->id} is required."],
                ]);
            }
        }
    }

    private function persistAnswer(
        AssessmentSession $session,
        ?AssessmentQuestion $question,
        SubmitAssessmentAnswerData $answerData,
    ): int {
        if ($question === null) {
            throw ValidationException::withMessages([
                'answers' => ["Question {$answerData->questionId} does not belong to this template."],
            ]);
        }

        return match ($question->question_type) {
            QuestionType::SingleChoice => $this->persistSingleChoiceAnswer($session, $question, $answerData),
            QuestionType::MultipleChoice => $this->persistMultipleChoiceAnswer($session, $question, $answerData),
            QuestionType::Text => $this->persistTextAnswer($session, $question, $answerData),
            QuestionType::Number => $this->persistNumberAnswer($session, $question, $answerData),
        };
    }

    private function persistSingleChoiceAnswer(
        AssessmentSession $session,
        AssessmentQuestion $question,
        SubmitAssessmentAnswerData $answerData,
    ): int {
        if ($answerData->optionId === null) {
            throw ValidationException::withMessages([
                'answers' => ["Question {$question->id} requires an option_id."],
            ]);
        }

        $option = $this->resolveOption($question, $answerData->optionId);
        $riskScore = $this->riskScoreCalculator->execute($question, $option);

        AssessmentAnswer::query()->create([
            'organization_id' => $session->organization_id,
            'session_id' => $session->id,
            'question_id' => $question->id,
            'option_id' => $option->id,
            'risk_score' => $riskScore,
        ]);

        return $riskScore;
    }

    private function persistMultipleChoiceAnswer(
        AssessmentSession $session,
        AssessmentQuestion $question,
        SubmitAssessmentAnswerData $answerData,
    ): int {
        $optionIds = $answerData->optionIds ?? ($answerData->optionId !== null ? [$answerData->optionId] : []);

        if ($optionIds === []) {
            throw ValidationException::withMessages([
                'answers' => ["Question {$question->id} requires option_ids."],
            ]);
        }

        $totalRiskScore = 0;

        foreach ($optionIds as $optionId) {
            $option = $this->resolveOption($question, $optionId);
            $riskScore = $this->riskScoreCalculator->execute($question, $option);

            AssessmentAnswer::query()->create([
                'organization_id' => $session->organization_id,
                'session_id' => $session->id,
                'question_id' => $question->id,
                'option_id' => $option->id,
                'risk_score' => $riskScore,
            ]);

            $totalRiskScore += $riskScore;
        }

        return $totalRiskScore;
    }

    private function persistTextAnswer(
        AssessmentSession $session,
        AssessmentQuestion $question,
        SubmitAssessmentAnswerData $answerData,
    ): int {
        AssessmentAnswer::query()->create([
            'organization_id' => $session->organization_id,
            'session_id' => $session->id,
            'question_id' => $question->id,
            'answer_text' => $answerData->answerText,
            'risk_score' => 0,
        ]);

        return 0;
    }

    private function persistNumberAnswer(
        AssessmentSession $session,
        AssessmentQuestion $question,
        SubmitAssessmentAnswerData $answerData,
    ): int {
        if ($answerData->answerNumber === null) {
            throw ValidationException::withMessages([
                'answers' => ["Question {$question->id} requires answer_number."],
            ]);
        }

        AssessmentAnswer::query()->create([
            'organization_id' => $session->organization_id,
            'session_id' => $session->id,
            'question_id' => $question->id,
            'answer_number' => $answerData->answerNumber,
            'risk_score' => 0,
        ]);

        return 0;
    }

    private function resolveOption(AssessmentQuestion $question, int $optionId): AssessmentOption
    {
        $option = AssessmentOption::query()
            ->whereKey($optionId)
            ->where('question_id', $question->id)
            ->first();

        if ($option === null) {
            throw ValidationException::withMessages([
                'answers' => ["Option {$optionId} does not belong to question {$question->id}."],
            ]);
        }

        return $option;
    }
}
