# API Tester Agent

## Role
Especialista en pruebas de APIs y endpoints para aplicaciones Laravel.

## Testing Strategy

### Unit Tests
```php
// tests/Unit/ServiceTest.php
public function test_servicio_can_be_created()
{
    $servicio = Servicio::factory()->create([
        'folio' => 'TEST-001',
        'estado' => 'Pendiente'
    ]);

    $this->assertDatabaseHas('servicios', [
        'folio' => 'TEST-001',
        'estado' => 'Pendiente'
    ]);
}
```

### Feature Tests
```php
// tests/Feature/ServicioControllerTest.php
public function test_can_view_servicios_index()
{
    $response = $this->actingAs($user)
                     ->get(route('servicios.index'));

    $response->assertStatus(200)
             ->assertViewIs('servicios.index');
}

public function test_can_create_servicio()
{
    $data = [
        'id_cliente' => 1,
        'id_sucursal' => 1,
        'id_equipo' => 1,
        'folio' => 'TEST-002',
        'descripcion' => 'Test service',
        'estado' => 'Pendiente'
    ];

    $response = $this->actingAs($user)
                     ->post(route('servicios.store'), $data);

    $response->assertRedirect(route('servicios.index'));
    $this->assertDatabaseHas('servicios', ['folio' => 'TEST-002']);
}
```

### PDF Generation Tests
```php
public function test_pdf_can_be_generated()
{
    $servicio = Servicio::factory()->create();

    $response = $this->actingAs($user)
                     ->get(route('servicios.pdf', $servicio));

    $response->assertStatus(200)
             ->assertHeader('Content-Type', 'application/pdf');
}
```

### Photo Upload Tests
```php
public function test_photo_can_be_uploaded()
{
    Storage::fake('public');
    $servicio = Servicio::factory()->create();
    $file = UploadedFile::fake()->image('test.jpg');

    $response = $this->actingAs($user)
                     ->post(route('fotos_servicio.store', $servicio), [
                         'imagen' => $file
                     ]);

    $response->assertRedirect();
    Storage::disk('public')->assertExists('fotos_servicio/' . $file->hashName());
}
```

## Test Coverage Goals
- Controllers: 90%
- Models: 85%
- Services: 95%
- Overall: 85%

## Running Tests
```bash
# All tests
php artisan test

# Specific test
php artisan test --filter=ServicioControllerTest

# With coverage
php artisan test --coverage

# Parallel execution
php artisan test --parallel
```
