<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGuideRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:prayer,supplication,wudhu,tayamum,mandi_wajib,haji,umrah,dzikir',
            'category' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'benefits' => 'nullable|string',
            'dalil' => 'nullable|string',
            'source' => 'nullable|string|max:255',
            'estimated_time' => 'nullable|integer|min:1',
            'difficulty' => 'required|string|in:mudah,sedang,sulit',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'status' => 'required|string|in:draft,published',
            'image' => 'nullable|image|max:1536', // max 1.5MB
            
            // Steps validation
            'steps' => 'nullable|array',
            'steps.*.id' => 'nullable|integer|exists:guide_steps,id',
            'steps.*.title' => 'required|string|max:255',
            'steps.*.description' => 'nullable|string',
            'steps.*.arabic' => 'nullable|string',
            'steps.*.latin' => 'nullable|string',
            'steps.*.translation' => 'nullable|string',
            'steps.*.duration' => 'nullable|integer|min:0',
            'steps.*.sort_order' => 'nullable|integer',
            'steps.*.image' => 'nullable|image|max:1536', // max 1.5MB
            'steps.*.audio' => 'nullable|mimes:mp3,wav,aac,m4a,ogg|max:5120', // max 5MB audio
            'steps.*.video' => 'nullable|mimes:mp4,mov,avi,webm|max:20480', // max 20MB video
        ];
    }
}
