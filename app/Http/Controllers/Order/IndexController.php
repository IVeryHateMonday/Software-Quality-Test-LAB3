<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\OrderStore;
use App\Http\Requests\Order\OrderUpdateStatus;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Orders",
 *     description="API для керування замовленнями: створення, оновлення статусів, перегляд"
 * )
 */
class IndexController extends Controller
{
    private string $file = 'orders.json';
    private array $availableStatuses = ['нове', 'на обробці', 'відправлено', 'виконано'];

    private function getOrders(): array
    {
        $path = storage_path($this->file);
        if (!file_exists($path)) {
            return [];
        }

        return json_decode(file_get_contents($path), true) ?? [];
    }

    private function saveOrders(array $orders): void
    {
        file_put_contents(
            storage_path($this->file),
            json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    /**
     * @OA\Post(
     *     path="/api/order/add",
     *     summary="Додати нове замовлення",
     *     description="Створює нове замовлення на покупку книги",
     *     tags={"Orders"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"customer_id","customer_name","book_id","quantity"},
     *             @OA\Property(property="customer_id", type="string", example="cust_001"),
     *             @OA\Property(property="customer_name", type="string", example="Іван Іванов"),
     *             @OA\Property(property="book_id", type="string", example="book_123"),
     *             @OA\Property(property="quantity", type="integer", example=3)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Замовлення успішно створено",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Замовлення успішно створено!"),
     *             @OA\Property(property="order", type="object",
     *                 @OA\Property(property="id", type="string", example="order_654af3a8b5e1"),
     *                 @OA\Property(property="customer_id", type="string", example="cust_001"),
     *                 @OA\Property(property="customer_name", type="string", example="Іван Іванов"),
     *                 @OA\Property(property="book_id", type="string", example="book_123"),
     *                 @OA\Property(property="quantity", type="integer", example=3),
     *                 @OA\Property(property="status", type="string", example="нове"),
     *                 @OA\Property(property="created_at", type="string", example="2025-11-06 21:00:00")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=422, description="Помилка валідації")
     * )
     */
    public function addOrder(OrderStore $request)
    {
        $orders = $this->getOrders();
        $data = $request->validated();

        $order = [
            'id' => uniqid('order_'),
            'customer_id' => $data['customer_id'],
            'book_id' => $data['book_id'],
            'customer_name' => $data['customer_name'],
            'quantity' => $data['quantity'],
            'status' => 'нове',
            'created_at' => now()->toDateTimeString(),
        ];

        $orders[$order['id']] = $order;
        $this->saveOrders($orders);

        return response()->json([
            'message' => 'Замовлення успішно створено!',
            'order' => $order,
        ], 201);
    }

    /**
     * @OA\Put(
     *     path="/api/order/updateStatus/{id}",
     *     summary="Оновити статус замовлення",
     *     description="Оновлює статус існуючого замовлення (нове, на обробці, відправлено, виконано)",
     *     tags={"Orders"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Ідентифікатор замовлення",
     *         required=true,
     *         @OA\Schema(type="string", example="order_654af3a8b5e1")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"status"},
     *             @OA\Property(property="status", type="string", example="відправлено")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Статус замовлення оновлено",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Статус замовлення оновлено!"),
     *             @OA\Property(property="order", type="object",
     *                 @OA\Property(property="id", type="string", example="order_654af3a8b5e1"),
     *                 @OA\Property(property="status", type="string", example="відправлено"),
     *                 @OA\Property(property="updated_at", type="string", example="2025-11-06 21:05:00")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=400, description="Неприпустимий статус"),
     *     @OA\Response(response=404, description="Замовлення не знайдено")
     * )
     */
    public function updateOrderStatus(OrderUpdateStatus $request, string $id)
    {
        $orders = $this->getOrders();

        if (!isset($orders[$id])) {
            return response()->json(['message' => 'Замовлення не знайдено!'], 404);
        }

        $newStatus = $request->validated()['status'];

        if (!in_array($newStatus, $this->availableStatuses, true)) {
            return response()->json([
                'message' => 'Неприпустимий статус!',
                'available_statuses' => $this->availableStatuses
            ], 400);
        }

        $orders[$id]['status'] = $newStatus;
        $orders[$id]['updated_at'] = now()->toDateTimeString();
        $this->saveOrders($orders);

        return response()->json([
            'message' => 'Статус замовлення оновлено!',
            'order' => $orders[$id],
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/order/{id}",
     *     summary="Отримати замовлення за ID",
     *     description="Повертає повну інформацію про конкретне замовлення",
     *     tags={"Orders"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID замовлення",
     *         required=true,
     *         @OA\Schema(type="string", example="order_654af3a8b5e1")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Інформація про замовлення",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="string", example="order_654af3a8b5e1"),
     *             @OA\Property(property="customer_name", type="string", example="Іван Іванов"),
     *             @OA\Property(property="book_id", type="string", example="book_123"),
     *             @OA\Property(property="quantity", type="integer", example=3),
     *             @OA\Property(property="status", type="string", example="нове")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Замовлення не знайдено")
     * )
     */
    public function getOrderById(string $id)
    {
        $orders = $this->getOrders();

        if (!isset($orders[$id])) {
            return response()->json(['message' => 'Замовлення не знайдено!'], 404);
        }

        return response()->json($orders[$id]);
    }

    /**
     * @OA\Get(
     *     path="/api/order/customer/{customerId}",
     *     summary="Отримати всі замовлення клієнта за його ID",
     *     description="Повертає список усіх замовлень, створених певним клієнтом",
     *     tags={"Orders"},
     *     @OA\Parameter(
     *         name="customerId",
     *         in="path",
     *         description="ID клієнта",
     *         required=true,
     *         @OA\Schema(type="string", example="cust_001")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Список замовлень клієнта",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="string", example="order_654af3a8b5e1"),
     *                 @OA\Property(property="book_id", type="string", example="book_123"),
     *                 @OA\Property(property="status", type="string", example="виконано")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=404, description="Замовлення не знайдено")
     * )
     */
    public function getOrdersByCustomer(string $customerId)
    {
        $orders = $this->getOrders();

        $customerOrders = array_filter($orders, function ($order) use ($customerId) {
            return $order['customer_id'] === $customerId;
        });

        if (empty($customerOrders)) {
            return response()->json(['message' => 'У цього клієнта немає замовлень.']);
        }

        return response()->json(array_values($customerOrders));
    }
}
