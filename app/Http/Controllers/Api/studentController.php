<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    // Listar todos los estudiantes
    public function index()
    {
        $students = Student::all();

        if ($students->isEmpty()) {
            return response()->json([
                'message' => 'No se encontraron estudiantes',
                'status' => 404
            ], 404);
        }

        return response()->json([
            'students' => $students,
            'status' => 200
        ], 200);
    }

    // Crear un nuevo estudiante
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|digits:10',
            'language' => 'required|in:English,Spanish'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en la validación de datos',
                'errors' => $validator->errors(),
                'status' => 400
            ], 400);
        }

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'language' => $request->language
        ]);

        if (!$student) {
            return response()->json([
                'message' => 'Error al crear estudiante',
                'status' => 500
            ], 500);
        }

        return response()->json([
            'message' => 'Estudiante creado',
            'student' => $student,
            'status' => 201
        ], 201);
    }

    // Mostrar un estudiante específico
    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ], 404);
        }

        return response()->json([
            'student' => $student,
            'status' => 200
        ], 200);
    }

    // Actualización completa (PUT)
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students,email,' . $id,
            'phone' => 'required|digits:10',
            'language' => 'required|in:English,Spanish'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en la validación de datos',
                'errors' => $validator->errors(),
                'status' => 400
            ], 400);
        }

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'language' => $request->language
        ]);

        return response()->json([
            'message' => 'Estudiante actualizado',
            'student' => $student,
            'status' => 200
        ], 200);
    }

    // Actualización parcial (PATCH)
    public function updatePartial(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|max:255',
            'email' => 'sometimes|email|unique:students,email,' . $id,
            'phone' => 'sometimes|digits:10',
            'language' => 'sometimes|in:English,Spanish'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en la validación de datos',
                'errors' => $validator->errors(),
                'status' => 400
            ], 400);
        }

        if ($request->has('name')) $student->name = $request->name;
        if ($request->has('email')) $student->email = $request->email;
        if ($request->has('phone')) $student->phone = $request->phone;
        if ($request->has('language')) $student->language = $request->language;

        $student->save();

        return response()->json([
            'message' => 'Estudiante actualizado parcialmente',
            'student' => $student,
            'status' => 200
        ], 200);
    }

    // Eliminar un estudiante
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ], 404);
        }

        $student->delete();

        return response()->json([
            'message' => 'Estudiante eliminado',
            'status' => 200
        ], 200);
    }
}