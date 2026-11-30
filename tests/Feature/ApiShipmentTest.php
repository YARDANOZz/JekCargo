<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\User;
use Tests\TestCase;

class ApiShipmentTest extends TestCase
{
    public function test_api_login_returns_token(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'admin@jekcargo.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user',
                'token',
                'token_type',
            ],
        ]);
    }

    public function test_api_shipments_list_requires_authentication(): void
    {
        $response = $this->getJson('/api/shipments');
        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_list_shipments_via_api(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/shipments');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data',
            'meta' => [
                'current_page',
                'total',
            ],
        ]);
    }

    public function test_customer_cannot_view_another_customer_shipment_via_api(): void
    {
        $customer1 = User::where('email', 'customer@jekcargo.com')->first();
        $customer2 = User::where('email', 'customer2@jekcargo.com')->first();

        $shipmentOfCust2 = Shipment::where('user_id', $customer2->id)->first();

        if ($customer1 && $shipmentOfCust2) {
            $response = $this->actingAs($customer1, 'sanctum')
                ->getJson("/api/shipments/{$shipmentOfCust2->id}");

            $response->assertStatus(403);
        }
    }
}
