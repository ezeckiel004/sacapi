<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Maison Aura API",
    version: "1.0.0",
    description: "API complète pour la boutique de luxe Maison Aura - Gestion de produits, panier, commandes, avis et dashboard admin"
)]

#[OA\Server(
    url: "http://localhost:8000",
    description: "Serveur de développement"
)]

#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT",
    description: "Token d'authentification Sanctum (Bearer {token})"
)]

#[OA\Schema(
    schema: "User",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "email", type: "string", format: "email"),
        new OA\Property(property: "is_admin", type: "boolean"),
        new OA\Property(property: "phone", type: "string"),
        new OA\Property(property: "address", type: "string"),
        new OA\Property(property: "city", type: "string"),
        new OA\Property(property: "postal_code", type: "string"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
    ]
)]

#[OA\Schema(
    schema: "Product",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "slug", type: "string"),
        new OA\Property(property: "description", type: "string"),
        new OA\Property(property: "price", type: "number", format: "float"),
        new OA\Property(property: "old_price", type: "number", format: "float", nullable: true),
        new OA\Property(property: "rating", type: "number", format: "float"),
        new OA\Property(property: "stock", type: "integer"),
        new OA\Property(property: "is_new", type: "boolean"),
        new OA\Property(property: "is_promo", type: "boolean"),
        new OA\Property(property: "sku", type: "string"),
        new OA\Property(property: "features", type: "array", items: new OA\Items(type: "string")),
        new OA\Property(property: "specifications", type: "object"),
    ]
)]

#[OA\Schema(
    schema: "ProductImage",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "url", type: "string"),
        new OA\Property(property: "sort_order", type: "integer"),
    ]
)]

#[OA\Schema(
    schema: "ProductColor",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "hex_code", type: "string"),
        new OA\Property(property: "name", type: "string"),
    ]
)]

#[OA\Schema(
    schema: "Category",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "slug", type: "string"),
        new OA\Property(property: "tagline", type: "string"),
        new OA\Property(property: "image_url", type: "string"),
        new OA\Property(property: "sort_order", type: "integer"),
        new OA\Property(property: "is_active", type: "boolean"),
    ]
)]

#[OA\Schema(
    schema: "Order",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "order_number", type: "string"),
        new OA\Property(property: "customer_name", type: "string"),
        new OA\Property(property: "customer_email", type: "string"),
        new OA\Property(property: "customer_phone", type: "string"),
        new OA\Property(property: "address", type: "string"),
        new OA\Property(property: "city", type: "string"),
        new OA\Property(property: "postal_code", type: "string"),
        new OA\Property(property: "subtotal", type: "number"),
        new OA\Property(property: "tax_amount", type: "number"),
        new OA\Property(property: "shipping_cost", type: "number"),
        new OA\Property(property: "discount_amount", type: "number"),
        new OA\Property(property: "total_price", type: "number"),
        new OA\Property(property: "payment_method", type: "string", enum: ["card", "paypal", "delivery"]),
        new OA\Property(property: "status", type: "string", enum: ["En attente", "Confirmé", "Expédié", "Livré", "Anulé"]),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
    ]
)]

#[OA\Schema(
    schema: "OrderItem",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "product_id", type: "integer"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "price", type: "number"),
        new OA\Property(property: "quantity", type: "integer"),
        new OA\Property(property: "color", type: "string"),
        new OA\Property(property: "image", type: "string"),
    ]
)]

#[OA\Schema(
    schema: "Review",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "product_id", type: "integer"),
        new OA\Property(property: "user_name", type: "string"),
        new OA\Property(property: "user_email", type: "string"),
        new OA\Property(property: "rating", type: "integer"),
        new OA\Property(property: "comment", type: "string"),
        new OA\Property(property: "is_approved", type: "boolean"),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
    ]
)]

#[OA\Schema(
    schema: "Theme",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "name", type: "string"),
        new OA\Property(property: "identifier", type: "string"),
        new OA\Property(property: "bg_page", type: "string"),
        new OA\Property(property: "text_primary", type: "string"),
        new OA\Property(property: "text_muted", type: "string"),
        new OA\Property(property: "accent", type: "string"),
        new OA\Property(property: "accent_hover", type: "string"),
        new OA\Property(property: "card_bg", type: "string"),
        new OA\Property(property: "border", type: "string"),
        new OA\Property(property: "is_active", type: "boolean"),
    ]
)]

#[OA\Schema(
    schema: "Coupon",
    type: "object",
    properties: [
        new OA\Property(property: "id", type: "integer"),
        new OA\Property(property: "code", type: "string"),
        new OA\Property(property: "type", type: "string", enum: ["percentage", "fixed"]),
        new OA\Property(property: "value", type: "number"),
        new OA\Property(property: "min_purchase", type: "number"),
        new OA\Property(property: "max_uses", type: "integer"),
        new OA\Property(property: "uses_count", type: "integer"),
        new OA\Property(property: "valid_from", type: "string", format: "date"),
        new OA\Property(property: "valid_until", type: "string", format: "date"),
        new OA\Property(property: "is_active", type: "boolean"),
    ]
)]
class Annotations
{
}
