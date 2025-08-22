<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

/**
 * FormRequest para validación de datos de categorías
 * Maneja la validación automática antes de llegar al controlador
 */
class CategoriaRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta petición
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        // Retornamos true porque no tenemos autenticación en este caso
        // En un sistema real con auth, aquí validarías permisos
        return true;
    }

    /**
     * Reglas de validación que se aplican a la petición
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => [
                'required',           // Campo obligatorio
                'string',            // Debe ser texto
                'max:100',           // Máximo 100 caracteres
                'unique:categorias', // Único en la tabla categorias
                'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/' // Solo letras y espacios
            ]
        ];
    }

    /**
     * Mensajes personalizados para las validaciones
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la categoría es obligatorio',
            'nombre.string' => 'El nombre debe ser un texto válido',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres',
            'nombre.unique' => 'Ya existe una categoría con este nombre',
            'nombre.regex' => 'El nombre solo puede contener letras y espacios'
        ];
    }

    /**
     * Atributos personalizados para los mensajes de error
     * 
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre de la categoría'
        ];
    }

    /**
     * Manejo personalizado de errores de validación para API
     * Importante para devolver JSON en lugar de redirección
     * 
     * @param Validator $validator
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $validator->errors()
        ], 422));
    }

    /**
     * Preparar datos antes de la validación
     * Útil para limpiar o formatear datos
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => trim($this->nombre ?? ''), // Eliminar espacios en blanco
        ]);
    }
}