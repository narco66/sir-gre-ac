<?php

namespace App\Notifications;

use App\Enums\WorkflowAction;
use App\Enums\WorkflowState;
use App\Models\Dataset;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DatasetStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Dataset $dataset,
        public WorkflowAction $action,
        public WorkflowState $fromState,
        public WorkflowState $toState,
        public ?string $comment = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject($this->getSubject())
            ->greeting("Bonjour {$notifiable->name},")
            ->line($this->getMainLine());

        if ($this->comment) {
            $message->line("**Commentaire:** {$this->comment}");
        }

        $message->line("**Dataset:** {$this->dataset->title}")
            ->line("**Code:** {$this->dataset->code}")
            ->line("**Nouveau statut:** {$this->toState->label()}")
            ->action('Voir le dataset', route('admin.datasets.show', $this->dataset));

        return $message;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'dataset_id' => $this->dataset->id,
            'dataset_title' => $this->dataset->title,
            'action' => $this->action->value,
            'from_state' => $this->fromState->value,
            'to_state' => $this->toState->value,
            'comment' => $this->comment,
        ];
    }

    protected function getSubject(): string
    {
        return match ($this->action) {
            WorkflowAction::SUBMIT => "Dataset soumis pour validation: {$this->dataset->code}",
            WorkflowAction::VALIDATE => "Dataset validé: {$this->dataset->code}",
            WorkflowAction::REJECT => "Dataset rejeté: {$this->dataset->code}",
            WorkflowAction::PUBLISH => "Dataset publié: {$this->dataset->code}",
            WorkflowAction::RETIRE => "Dataset retiré: {$this->dataset->code}",
            default => "Changement de statut du dataset: {$this->dataset->code}",
        };
    }

    protected function getMainLine(): string
    {
        return match ($this->action) {
            WorkflowAction::SUBMIT => "Un dataset a été soumis pour validation et nécessite votre attention.",
            WorkflowAction::VALIDATE => "Le dataset a été validé et peut maintenant être publié.",
            WorkflowAction::REJECT => "Le dataset a été rejeté. Veuillez consulter les commentaires pour les corrections nécessaires.",
            WorkflowAction::PUBLISH => "Le dataset a été publié et est maintenant accessible au public.",
            WorkflowAction::RETIRE => "Le dataset a été retiré du système.",
            default => "Le statut du dataset a changé de {$this->fromState->label()} à {$this->toState->label()}.",
        };
    }
}
