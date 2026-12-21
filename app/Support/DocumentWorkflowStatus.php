<?php

namespace App\Support;

class DocumentWorkflowStatus
{
    public const DRAFT = 'DRAFT';
    public const PENDING_REVIEW = 'PENDING_REVIEW';
    public const REVIEWER_REWORK = 'REVIEWER_REWORK';
    public const PENDING_APPROVAL = 'PENDING_APPROVAL';
    public const APPROVAL_REWORK = 'APPROVAL_REWORK';
    public const REJECTED = 'REJECTED';
    public const PUBLISHED = 'PUBLISHED';
    public const ARCHIVED = 'ARCHIVED';

    public static function labels(): array
    {
        return [
            self::DRAFT => 'Draft',
            self::PENDING_REVIEW => 'Pending Review',
            self::REVIEWER_REWORK => 'Reviewer Rework',
            self::PENDING_APPROVAL => 'Pending Approval',
            self::APPROVAL_REWORK => 'Approval Rework',
            self::REJECTED => 'Rejected',
            self::PUBLISHED => 'Published',
            self::ARCHIVED => 'Archived',
        ];
    }

    public static function label(string $key): string
    {
        return self::labels()[$key] ?? $key;
    }

    public static function slug(string $key): string
    {
        return strtolower(str_replace('_', '-', $key));
    }

    public static function tone(string $key): string
    {
        return self::slug($key);
    }

    public static function color(string $key): string
    {
        return match ($key) {
            self::DRAFT => '#5170fe',
            self::PENDING_REVIEW => '#EC930D',
            self::REVIEWER_REWORK => '#f97316',
            self::PENDING_APPROVAL => '#7c3aed',
            self::APPROVAL_REWORK => '#db2777',
            self::REJECTED => '#d22730',
            self::PUBLISHED => '#039855',
            self::ARCHIVED => '#667085',
            default => '#5170fe',
        };
    }

    public static function slugFromLabel(string $label): string
    {
        $key = match ($label) {
            'Reviewed' => self::PENDING_APPROVAL,
            'Current draft' => self::DRAFT,
            'Superseded' => self::ARCHIVED,
            default => array_search($label, self::labels(), true),
        };

        return self::slug(is_string($key) ? $key : self::DRAFT);
    }

    public static function transitions(): array
    {
        return [
            self::DRAFT => [self::PENDING_REVIEW],
            self::PENDING_REVIEW => [self::REVIEWER_REWORK, self::PENDING_APPROVAL, self::REJECTED],
            self::REVIEWER_REWORK => [self::PENDING_REVIEW],
            self::PENDING_APPROVAL => [self::APPROVAL_REWORK, self::PUBLISHED, self::REJECTED],
            self::APPROVAL_REWORK => [self::PENDING_APPROVAL],
            self::PUBLISHED => [self::ARCHIVED],
            self::REJECTED => [self::ARCHIVED],
            self::ARCHIVED => [],
        ];
    }

    public static function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::transitions()[$from] ?? [], true);
    }

    public static function targetForAction(string $action, string $current): ?string
    {
        return match ($action) {
            'send_to_review' => self::PENDING_REVIEW,
            'send_to_approval' => self::PENDING_APPROVAL,
            'send_back' => $current === self::PENDING_APPROVAL ? self::APPROVAL_REWORK : self::REVIEWER_REWORK,
            'reject' => self::REJECTED,
            'publish' => self::PUBLISHED,
            'archive' => self::ARCHIVED,
            default => null,
        };
    }

    public static function commentRequired(string $action): bool
    {
        return in_array($action, [
            'send_to_review',
            'send_to_approval',
            'send_back',
            'reject',
            'publish',
            'comment',
        ], true);
    }
}
