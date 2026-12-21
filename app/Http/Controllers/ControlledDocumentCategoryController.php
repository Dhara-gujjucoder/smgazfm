<?php

namespace App\Http\Controllers;

use App\Models\ControlledDocument;
use App\Models\ControlledDocumentCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ControlledDocumentCategoryController extends Controller
{
    public function index()
    {
        $categories = ControlledDocumentCategory::query()
            ->with('defaultOwner:id,name')
            ->withCount([
                'documents',
                'documents as signature_count' => function ($query) {
                    $query->where('classification', 'signature_required');
                },
                'documents as company_count' => function ($query) {
                    $query->where('classification', 'company_document');
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $owners = User::query()
            ->where('status', 1)
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['learner', 'admin', 'super_admin']);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('document-new.categories.index', [
            'categories' => $categories,
            'owners' => $owners,
            'audienceOptions' => ControlledDocumentCategory::AUDIENCE_OPTIONS,
            'stats' => ControlledDocument::dashboardStats(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateCategoryRequest($request);

        $category = ControlledDocumentCategory::create([
            'name' => $validated['category_name'],
            'slug' => $this->uniqueSlug($validated['category_name']),
            'description' => $validated['description'] ?? null,
            'default_owner_id' => $validated['default_owner_id'] ?? null,
            'default_review_cycle' => $validated['default_review_cycle'] ?? null,
            'default_audience' => $validated['default_audience'] ?? null,
            'sort_order' => (int) ControlledDocumentCategory::max('sort_order') + 1,
            'status' => 1,
            'created_by' => auth()->id(),
        ]);

        if ($category) {
            return response()->json(['success' => true, 'msg' => 'Category created successfully']);
        }

        return response()->json(['fail' => true, 'msg' => 'Category not created, please try again.']);
    }

    public function edit($id)
    {
        $category = ControlledDocumentCategory::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description ?? '',
                'default_owner_id' => $category->default_owner_id,
                'default_review_cycle' => $category->default_review_cycle,
                'default_audience' => $category->default_audience,
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $category = ControlledDocumentCategory::findOrFail($id);

        $validated = $this->validateCategoryRequest($request, $category->id);

        $payload = [
            'name' => $validated['category_name'],
            'description' => $validated['description'] ?? null,
            'default_owner_id' => $validated['default_owner_id'] ?? null,
            'default_review_cycle' => $validated['default_review_cycle'] ?? null,
            'default_audience' => $validated['default_audience'] ?? null,
        ];

        if ($category->name !== $validated['category_name']) {
            $payload['slug'] = $this->uniqueSlug($validated['category_name'], $category->id);
        }

        $updated = $category->update($payload);

        if ($updated) {
            return response()->json(['success' => true, 'msg' => 'Category updated successfully']);
        }

        return response()->json(['fail' => true, 'msg' => 'Category not updated, please try again.']);
    }

    public function destroy($id)
    {
        $category = ControlledDocumentCategory::query()->findOrFail($id);
        $documentCount = $category->documents()->count();

        if ($documentCount > 0) {
            $label = $documentCount === 1 ? 'document' : 'documents';

            return response()->json([
                'success' => false,
                'can_delete' => false,
                'msg' => 'This category cannot be deleted because it contains '.$documentCount.' '.$label.'. Remove or reassign those documents first.',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'can_delete' => true,
            'msg' => 'Category deleted successfully.',
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name) ?: 'category';
        $base = $slug;
        $i = 1;

        while (
            ControlledDocumentCategory::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function validateCategoryRequest(Request $request, ?int $ignoreId = null): array
    {
        $request->merge([
            'category_name' => trim((string) $request->input('category_name', '')),
            'description' => trim((string) $request->input('description', '')) ?: null,
            'default_owner_id' => $request->filled('default_owner_id') ? $request->input('default_owner_id') : null,
            'default_review_cycle' => $request->filled('default_review_cycle') ? $request->input('default_review_cycle') : null,
            'default_audience' => $request->filled('default_audience') ? $request->input('default_audience') : null,
        ]);

        $audienceKeys = array_keys(ControlledDocumentCategory::AUDIENCE_OPTIONS);

        return $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('controlled_document_categories', 'name')
                    ->ignore($ignoreId)
                    ->whereNull('deleted_at'),
            ],
            'description' => 'nullable|string|max:2000',
            'default_owner_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('status', 1),
            ],
            'default_review_cycle' => 'nullable|integer|in:12,24,36',
            'default_audience' => ['nullable', 'string', Rule::in($audienceKeys)],
        ], [
            'category_name.required' => 'The category name field is required.',
            'category_name.max' => 'The category name may not be greater than 255 characters.',
            'category_name.unique' => 'This category name already exists.',
            'description.max' => 'The description may not be greater than 2000 characters.',
            'default_owner_id.exists' => 'Please select a valid default owner.',
            'default_review_cycle.in' => 'Please select a valid review cycle.',
            'default_audience.in' => 'Please select a valid default audience.',
        ]);
    }
}
