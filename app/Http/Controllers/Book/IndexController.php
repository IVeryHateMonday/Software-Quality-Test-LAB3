<?php

namespace App\Http\Controllers\Book;

use App\Http\Controllers\Controller;
use App\Http\Requests\Book\BookStore;
use App\Http\Requests\Book\BookUpdate;
use Illuminate\Support\Facades\Storage;

class IndexController extends Controller
{
    private string $filePath = 'books.json';

    private function saveBooksToFile(array $books): void
    {
        Storage::put($this->filePath, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    private function getBooksFromFile(): array
    {
        if (!Storage::exists($this->filePath)) {
            return [];
        }

        $content = Storage::get($this->filePath);
        return json_decode($content, true) ?? [];
    }

    /**
     * @OA\Post(
     *     path="/api/book/addBook",
     *     summary="Додати нову книгу",
     *     tags={"Books"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","price","quantity"},
     *             @OA\Property(property="title", type="string", example="Мистецтво програмування"),
     *             @OA\Property(property="price", type="number", format="float", example=299.99),
     *             @OA\Property(property="quantity", type="integer", example=10),
     *             @OA\Property(property="description", type="string", example="Класична книга Дональда Кнута про алгоритми.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Книгу успішно додано",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Книгу успішно додано!"),
     *             @OA\Property(property="book", type="object",
     *                 @OA\Property(property="id", type="string", example="65f3c1a2b9e3e"),
     *                 @OA\Property(property="title", type="string", example="Мистецтво програмування"),
     *                 @OA\Property(property="price", type="number", example=299.99),
     *                 @OA\Property(property="quantity", type="integer", example=10),
     *                 @OA\Property(property="description", type="string", example="Класична книга Дональда Кнута про алгоритми.")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Помилка валідації"
     *     )
     * )
     */
    public function addBook(BookStore $request)
    {
        $data = $request->validated();

        $book = [
            'id' => uniqid(),
            'title' => $data['title'],
            'price' => $data['price'],
            'quantity' => $data['quantity'],
            'description' => $data['description'] ?? ''
        ];

        $books = $this->getBooksFromFile();
        $books[$book['id']] = $book;

        $this->saveBooksToFile($books);

        return response()->json([
            'message' => 'Книгу успішно додано!',
            'book' => $book
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/book/ShowInventor",
     *     summary="Отримати список усіх книг",
     *     tags={"Books"},
     *     @OA\Response(
     *         response=200,
     *         description="Список усіх книг",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="string", example="65f3c1a2b9e3e"),
     *                 @OA\Property(property="title", type="string", example="Мистецтво програмування"),
     *                 @OA\Property(property="price", type="number", example=299.99),
     *                 @OA\Property(property="quantity", type="integer", example=10),
     *                 @OA\Property(property="description", type="string", example="Класична книга Дональда Кнута про алгоритми.")
     *             )
     *         )
     *     )
     * )
     */
    public function getAllBooks()
    {
        $books = $this->getBooksFromFile();
        return response()->json(array_values($books));
    }

    /**
     * @OA\Put(
     *     path="/api/book/update/{id}",
     *     summary="Оновити інформацію про книгу",
     *     tags={"Books"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID книги",
     *         @OA\Schema(type="string", example="65f3c1a2b9e3e")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="Оновлена назва книги"),
     *             @OA\Property(property="price", type="number", example=259.99),
     *             @OA\Property(property="quantity", type="integer", example=7),
     *             @OA\Property(property="description", type="string", example="Оновлений опис книги.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Інформацію про книгу оновлено",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Інформацію про книгу оновлено!"),
     *             @OA\Property(property="book", type="object",
     *                 @OA\Property(property="id", type="string", example="65f3c1a2b9e3e"),
     *                 @OA\Property(property="title", type="string", example="Оновлена назва книги"),
     *                 @OA\Property(property="price", type="number", example=259.99),
     *                 @OA\Property(property="quantity", type="integer", example=7),
     *                 @OA\Property(property="description", type="string", example="Оновлений опис книги.")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Книгу не знайдено"
     *     )
     * )
     */
    public function updateBook(BookUpdate $request, string $id)
    {
        $books = $this->getBooksFromFile();

        if (!isset($books[$id])) {
            return response()->json(['message' => 'Книгу не знайдено!'], 404);
        }

        $data = $request->validated();

        foreach ($data as $key => $value) {
            $books[$id][$key] = $value;
        }

        $this->saveBooksToFile($books);

        return response()->json([
            'message' => 'Інформацію про книгу оновлено!',
            'book' => $books[$id]
        ], 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/book/{id}",
     *     summary="Видалити книгу",
     *     tags={"Books"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID книги, яку потрібно видалити",
     *         @OA\Schema(type="string", example="65f3c1a2b9e3e")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Книгу успішно видалено",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Книгу успішно видалено!")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Книгу не знайдено"
     *     )
     * )
     */
    public function deleteBook(string $id)
    {
        $books = $this->getBooksFromFile();

        if (!isset($books[$id])) {
            return response()->json(['message' => 'Книгу не знайдено!'], 404);
        }

        unset($books[$id]);
        $this->saveBooksToFile($books);

        return response()->json(['message' => 'Книгу успішно видалено!']);
    }
}
