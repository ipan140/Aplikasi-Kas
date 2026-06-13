<?php

namespace App;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "GuyubKas API Documentation",
    description: "Dokumentasi API untuk aplikasi GuyubKas, termasuk fitur Autentikasi."
)]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    description: "Masukkan token di sini (tanpa awalan Bearer)"
)]
class SwaggerInfo
{
    // Class kosong ini sengaja dibuat khusus untuk dibaca oleh scanner Swagger.
}
