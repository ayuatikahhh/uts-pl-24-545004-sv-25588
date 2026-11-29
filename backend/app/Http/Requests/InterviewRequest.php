<?php

namespace App\Http\Requests;

use App\Models\Interview;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class InterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $application = $this->route('application');

        return [
            'scheduled_at' => [
                'required',
                'date_format:Y-m-d H:i',
                // BR-J3: waktu yang sama pada lamaran yang sama ditolak
                Rule::unique('interviews')->where('application_id', $application->id),
            ],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Aturan yang bergantung pada lamaran, bukan pada isi field.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $application = $this->route('application');

                // BR-J1: jadwal hanya untuk lamaran berstatus interview
                if ($application->status !== 'interview') {
                    $validator->errors()->add('application', 'Jadwal hanya dapat ditambahkan pada lamaran berstatus interview.');
                } elseif ($application->interviews()->count() >= Interview::MAX_PER_APPLICATION) {
                    // BR-J2: maksimal 3 jadwal per lamaran
                    $validator->errors()->add('application', 'Satu lamaran maksimal memiliki '.Interview::MAX_PER_APPLICATION.' jadwal.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'scheduled_at.unique' => 'Jadwal pada waktu ini sudah ada.',
            'scheduled_at.date_format' => 'Format waktu harus YYYY-MM-DD HH:MM.',
        ];
    }

    /**
     * Sama seperti ApplicationRequest: yang dicatat hanya NAMA field yang gagal.
     */
    protected function failedValidation(Validator $validator): void
    {
        Log::warning('Interview validation failed', [
            'user_id' => $this->user()?->id,
            'action' => 'interview.create',
            'reason' => 'validation_failed',
            'failed_fields' => array_keys($validator->errors()->messages()),
        ]);

        parent::failedValidation($validator);
    }
}