<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIntakeEntryRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'in:food,water'],
            'name' => ['nullable', 'string', 'max:120', 'required_if:type,food'],
            'calories' => ['nullable', 'numeric', 'min:0', 'required_if:type,food'],
            'protein' => ['nullable', 'numeric', 'min:0'],
            'fats' => ['nullable', 'numeric', 'min:0'],
            'carbs' => ['nullable', 'numeric', 'min:0'],
            'consumed_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Выберите тип записи.',
            'type.in' => 'Некорректный тип записи.',
            'name.required_if' => 'Укажите название еды.',
            'calories.required_if' => 'Укажите калории.',
            'calories.numeric' => 'Калории должны быть числом.',
            'protein.numeric' => 'Белки должны быть числом.',
            'fats.numeric' => 'Жиры должны быть числом.',
            'carbs.numeric' => 'Углеводы должны быть числом.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'calories' => $this->input('calories', 0),
            'protein' => $this->input('protein', 0),
            'fats' => $this->input('fats', 0),
            'carbs' => $this->input('carbs', 0),
        ]);
    }
}
