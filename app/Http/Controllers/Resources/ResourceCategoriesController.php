<?php

namespace App\Http\Controllers\Resources;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\ResourceCategory;

use App\Http\Controllers\Controller;
use App\Models\ResourceDocumentLearner;
use App\Services\Resources\ResourceCategoryDataTableService;

class ResourceCategoriesController extends Controller
{
    public function __construct() {}

    public function index(Request $request, ResourceCategoryDataTableService $dataTableService)
    {
        $data['page_title'] = 'Categories';
        if ($request->ajax()) {
            return $dataTableService->get($request);
        }

        $data['parents'] = ResourceCategory::whereNull('parent_category_id')
            ->where('status', 1)
            ->orderBy('category')
            ->get();

        return view('resources.categories.index', $data);
    }

    public function store(Request $request)
    {
        $parentCategoryId = $this->resolveParentCategoryId($request);

        $request->merge(['parent_category_id' => $parentCategoryId]);

        $request->validate([
            'category' => 'required|max:255',
            'parent_category_id' => [
                Rule::requiredIf(fn () => (string) $request->input('is_parent') === '0'),
                'nullable',
                'integer',
                Rule::exists('resource_categories', 'id')->where(function ($query) {
                    $query->whereNull('parent_category_id');
                }),
            ],
        ], [
            'category.required' => 'The Category field is required',
            'category.max' => 'Maximum length is 255 characters.',
            'parent_category_id.required' => 'The Parent Category field is required',
            'parent_category_id.exists' => 'The selected parent category is invalid.',
        ]);

        $store = ResourceCategory::create([
            'category' => $request->category,
            'description' => $request->description,
            'status' => $request->status,
            'parent_category_id' => $parentCategoryId,
        ]);

        if ($store) {
            return response()->json(['success' => true, 'msg' => 'Category created successfully']);
        }

        return response()->json(['fail' => true, 'msg' => 'Group not created, please try again.']);
    }

    public function update(Request $request, $id)
    {
        $category = ResourceCategory::findOrFail($id);
        $parentCategoryId = $this->resolveParentCategoryId($request, (int) $id);

        $request->merge(['parent_category_id' => $parentCategoryId]);

        $request->validate([
            'category' => 'required|max:255',
            'parent_category_id' => [
                Rule::requiredIf(fn () => (string) $request->input('is_parent') === '0'),
                'nullable',
                'integer',
                Rule::notIn([(int) $id]),
                Rule::exists('resource_categories', 'id')->where(function ($query) use ($id) {
                    $query->whereNull('parent_category_id')->where('id', '!=', $id);
                }),
            ],
        ], [
            'category.required' => 'The Category field is required',
            'category.max' => 'Maximum length is 255 characters.',
            'parent_category_id.required' => 'The Parent Category field is required',
            'parent_category_id.exists' => 'The selected parent category is invalid.',
            'parent_category_id.not_in' => 'A category cannot be its own parent.',
        ]);

        $update = $category->update([
            'category' => $request->category,
            'description' => $request->description,
            'status' => $request->status,
            'parent_category_id' => $parentCategoryId,
        ]);

        if ($update) {
            return response()->json(['success' => true, 'msg' => 'Category update successfully']);
        }

        return response()->json(['fail' => true, 'msg' => 'Group not updated, please try again.']);
    }

    public function isDeletable($id)
    {
        $category = ResourceCategory::find($id);

        if (!$category) {
            return response()->json([
                'is_deletable' => false,
                'message' => 'Category not found.',
            ]);
        }

        if ($category->children()->exists()) {
            $childCount = $category->children()->count();
            $html_message = '<div><div>This category has ' . $childCount . ' child categor' . ($childCount === 1 ? 'y' : 'ies') . '.';
            $html_message .= '<div class="note-box mx-auto-note"><p><b>Note:</b> Category cannot be deleted while it has child categories. Remove or reassign child categories first, or set this category to inactive.</p></div></div></div>';

            return response()->json([
                'is_deletable' => false,
                'message' => $html_message,
            ]);
        }

        /***** Check if category has documents *****/
        $documents = $category->resourceDocuments;

        if ($documents->count() > 0) {
            $html_message = "<div><div>There are {$documents->count()} Document(s) present in this Category.";
            $html_message .= '<div><ul>';
            $html_message .= '<li class="heading-cls">
                        <span class="content-name">' . 'Documents' . ': (' . $documents->count() . ')</span>
                        <ul class="sub-heading">';

            $category_aknowledge_count = 0;
            $category_read_count = 0;
            /***** Check statuses in resource_document_learners *****/
            foreach ($documents as $doc) {
                if ($doc->documentAcknowledgeCount()->count() > 0) {
                    $doc_status = 'Acknowledge';
                } elseif ($doc->documentReadCount()->count() > 0 && $doc->documentAcknowledgeCount()->count() == 0) {
                    $doc_status = 'Read';
                } else {
                    $doc_status = 'Unread';
                }

                $category_aknowledge_count += $doc->documentAcknowledgeCount()->count();
                $category_read_count += $doc->documentReadCount()->count();
                $html_message .= '<li>' . htmlspecialchars($doc->doc_title) . ' (' . $doc_status . ')' . '</li>';
            }

            $html_message .= '</ul></li>';
            $html_message .= '
                    <div class="note-box mx-auto-note">
                        <p><b>Note:</b> Since this category has acknowledged documents, deletion is not allowed. You may only set the category to inactive.</p>
                    </div>';
            $html_message .= '</ul></div>';

            if ($category_aknowledge_count > 0) {
                return response()->json([
                    'is_deletable' => false,
                    'message' => $html_message
                ]);
            } elseif ($category_read_count > 0 && $category_aknowledge_count == 0) {
                return response()->json([
                    'is_deletable' => true,
                    'message' =>  $html_message
                ]);
            } else {
                return response()->json([
                    'is_deletable' => true,
                    'message' =>  $html_message
                ]);
            }
        }

        return response()->json([
            'is_deletable' => true,
            'message' => 'Are you sure you want to permanently delete this category?'
        ]);
    }

    public function destroy($id)
    {
        $category = ResourceCategory::find($id);

        if (!$category) {
            return response()->json(['fail' => true, 'msg' => 'Category not found.'], 404);
        }

        if ($category->children()->exists()) {
            return response()->json([
                'fail' => true,
                'msg' => 'Category cannot be deleted while it has child categories.',
            ], 422);
        }

        $delete = $category->delete();
        if ($delete) {
            return response()->json(['success' => true, 'msg' => 'Category deleted successfully']);
        }

        return response()->json(['fail' => true, 'msg' => 'Category not deleted, please try again.']);
    }

    public function deactive($id)
    {
        $category = ResourceCategory::find($id);
        if ($category) {
            $category->update(['status' => 0]);
            return response()->json(['success' => true, 'msg' => 'Category inactivated successfully']);
        }
        return response()->json(['success' => false, 'msg' => 'Category not found'], 404);
    }

    /**
     * Parent type => null; Child type => selected parent id.
     */
    private function resolveParentCategoryId(Request $request, ?int $excludeId = null): ?int
    {
        if ((string) $request->input('is_parent') === '1') {
            return null;
        }

        $parentId = $request->input('parent_category_id');
        if ($parentId === null || $parentId === '') {
            return null;
        }

        $parentId = (int) $parentId;
        if ($excludeId !== null && $parentId === $excludeId) {
            return null;
        }

        return $parentId;
    }
}
