<?php

namespace App\Http\Requests\Employer\Concerns;

use App\Support\JobListingOptions;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait ValidatesJobListing
{
    /**
     * @return array<string, mixed>
     */
    protected function jobListingRules(bool $publishing = false): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'employment_type' => [
                'required',
                Rule::in(array_keys(JobListingOptions::employmentTypes())),
            ],
            'workplace_type' => [
                'required',
                Rule::in(array_keys(JobListingOptions::workplaceTypes())),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'min:0'],
            'salary_currency' => ['nullable', 'string', 'size:3'],
            'expires_at' => ['nullable', 'date'],
            'selected_skills' => ['array'],
            'selected_skills.*' => ['integer', 'distinct', 'exists:skills,id'],
            'required_skills' => ['array'],
            'required_skills.*' => ['integer', 'distinct', 'exists:skills,id'],
            'intent' => ['required', Rule::in(['save', 'publish'])],
        ];

        if ($publishing) {
            $rules['expires_at'][] = 'after:today';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    protected function jobListingMessages(): array
    {
        return [
            'title.required' => 'عنوان الوظيفة مطلوب.',
            'description.required' => 'وصف الوظيفة مطلوب.',
            'category_id.required' => 'التصنيف مطلوب.',
            'category_id.exists' => 'التصنيف المحدد غير صالح.',
            'employment_type.required' => 'نوع التوظيف مطلوب.',
            'employment_type.in' => 'نوع التوظيف المحدد غير صالح.',
            'workplace_type.required' => 'نوع مكان العمل مطلوب.',
            'workplace_type.in' => 'نوع مكان العمل المحدد غير صالح.',
            'salary_min.integer' => 'الحد الأدنى للراتب يجب أن يكون رقماً.',
            'salary_max.integer' => 'الحد الأعلى للراتب يجب أن يكون رقماً.',
            'salary_max.gte' => 'الحد الأعلى للراتب يجب أن يكون أكبر من أو يساوي الحد الأدنى.',
            'salary_currency.size' => 'رمز العملة يجب أن يكون ثلاثة أحرف.',
            'expires_at.after' => 'تاريخ انتهاء الوظيفة يجب أن يكون في المستقبل.',
            'required_skills.*.exists' => 'إحدى المهارات المطلوبة غير صالحة.',
            'selected_skills.*.exists' => 'إحدى المهارات المحددة غير صالحة.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $selected = $this->input('selected_skills', []);
            $required = $this->input('required_skills', []);

            if (is_array($selected) && is_array($required)) {
                $selectedIds = array_map('intval', $selected);
                $requiredIds = array_map('intval', $required);

                if (array_diff($requiredIds, $selectedIds) !== []) {
                    $validator->errors()->add(
                        'required_skills',
                        'المهارات المطلوبة يجب أن تكون ضمن المهارات المحددة.',
                    );
                }
            }

            $min = $this->input('salary_min');
            $max = $this->input('salary_max');

            if (filled($min) && filled($max) && (int) $max < (int) $min) {
                $validator->errors()->add(
                    'salary_max',
                    'الحد الأعلى للراتب يجب أن يكون أكبر من أو يساوي الحد الأدنى.',
                );
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'location' => $this->input('location') ?: null,
            'salary_min' => $this->input('salary_min') !== '' ? $this->input('salary_min') : null,
            'salary_max' => $this->input('salary_max') !== '' ? $this->input('salary_max') : null,
            'salary_currency' => $this->input('salary_currency') ?: null,
            'expires_at' => $this->input('expires_at') ?: null,
        ]);
    }
}
