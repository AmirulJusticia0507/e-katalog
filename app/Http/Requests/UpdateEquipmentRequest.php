<?php

namespace App\Http\Requests;

use App\Models\Equipment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEquipmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * Normalize text input before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => is_string($this->code) ? trim($this->code) : $this->code,
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $equipment = $this->route('equipment');
        $equipmentId = $equipment instanceof Equipment ? $equipment->getKey() : $equipment;

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('equipment', 'code')->ignore($equipmentId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Kode peralatan wajib diisi.',
            'code.string' => 'Kode peralatan harus berupa teks.',
            'code.max' => 'Kode peralatan maksimal 50 karakter.',
            'code.unique' => 'Kode peralatan sudah digunakan oleh peralatan lain.',
            'name.required' => 'Nama peralatan wajib diisi.',
            'name.string' => 'Nama peralatan harus berupa teks.',
            'name.max' => 'Nama peralatan maksimal 255 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.integer' => 'Kategori tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Aktif atau Nonaktif.',
        ];
    }
}
