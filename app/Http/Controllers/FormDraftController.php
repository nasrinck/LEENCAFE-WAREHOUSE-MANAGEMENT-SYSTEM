<?php

namespace App\Http\Controllers;

use App\Models\FormDraft;
use Illuminate\Http\Request;

class FormDraftController extends Controller
{
    /**
     * Retrieve the saved draft for the logged-in user.
     */
    public function show(Request $request, string $formKey)
    {
        $draft = FormDraft::where('user_id', auth()->id())
            ->where('form_key', $formKey)
            ->first();

        return response()->json([
            'success' => true,
            'draft' => $draft ? $draft->draft_data : null,
        ]);
    }

    /**
     * Save or update the draft.
     */
    public function store(Request $request, string $formKey)
    {
        $validated = $request->validate([
            'draft_data' => ['required', 'array'],
        ]);

        $draft = FormDraft::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'form_key' => $formKey,
            ],
            [
                'draft_data' => $validated['draft_data'],
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Draft saved successfully.',
            'draft_id' => $draft->id,
        ]);
    }

    /**
     * Delete the draft after successful form submission.
     */
    public function destroy(string $formKey)
    {
        FormDraft::where('user_id', auth()->id())
            ->where('form_key', $formKey)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Draft deleted successfully.',
        ]);
    }
}