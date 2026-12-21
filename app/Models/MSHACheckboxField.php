<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class MSHACheckboxField extends Model
{
    protected $guarded = [];
    protected $table = "msha_checkbox_fields";

    public static function field_options()
    {
        return [
            1 => 'Approved Training Received',
            2 => 'Location A',
            3 => 'Industry B',
            4 => 'Completed Subjects',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public static function forMshaTrainingType(?int $mshaTrainingTypeId): Collection
    {
        $query = static::active()->orderBy('field')->orderBy('title');

        if (!$mshaTrainingTypeId) {
            return $query->where('is_training_type', 0)->get();
        }

        $pivotIds = ScheduleTemplateMshaChecklistField::where('msha_training_type_id', $mshaTrainingTypeId)
            ->pluck('msha_checkbox_field_id');

        if ($pivotIds->isEmpty()) {
            return $query->where('is_training_type', 0)->get();
        }

        $fieldIds = array_values(array_unique(array_merge(
            $pivotIds->toArray(),
            static::lockedOtherCheckboxIds()
        )));

        return $query->whereIn('id', $fieldIds)->get();
    }

    public static function lockedOtherCheckboxIds(): array
    {
        return static::active()
            ->whereIn('field', [1, 4])
            ->where(function ($query) {
                $query->where('is_other', 1)
                    ->orWhere('title', 'Other (Specify)');
            })
            ->pluck('id')
            ->toArray();
    }

    public static function splitRegularAndOther(Collection $fields): array
    {
        $regular = $fields
            ->filter(fn ($field) => !$field->is_other && $field->title !== 'Other (Specify)')
            ->values();
        $other = $fields->first(fn ($field) => $field->is_other || $field->title === 'Other (Specify)');

        return [$regular, $other];
    }

    public static function orderedWithOtherLast(Collection $fields): Collection
    {
        [$regular, $other] = static::splitRegularAndOther($fields);

        return $other ? $regular->push($other) : $regular;
    }

    public static function newTaskFieldId(): ?int
    {
        return static::active()
            ->where('field', 1)
            ->where('title', 'New Task')
            ->value('id');
    }

    public static function otherFieldIdsForField(int $field): array
    {
        return static::active()
            ->where('field', $field)
            ->where(function ($query) {
                $query->where('is_other', 1)
                    ->orWhere('title', 'Other (Specify)');
            })
            ->pluck('id')
            ->toArray();
    }

    public static function allowedIdsForMshaTrainingType(?int $mshaTrainingTypeId): array
    {
        return static::forMshaTrainingType($mshaTrainingTypeId)->pluck('id')->map(fn ($id) => (string) $id)->toArray();
    }
}
