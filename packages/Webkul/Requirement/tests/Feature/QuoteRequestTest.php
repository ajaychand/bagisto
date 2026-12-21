<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Webkul\Requirement\Enums\RequestStatus;
use Webkul\Requirement\Models\QuoteAttachment;
use Webkul\Requirement\Models\QuoteRequest;

// ============================================================================
// Access
// ============================================================================

it('should redirect a guest away from the requirement form', function (): void {
    $this->get(route('shop.requirements.create'))->assertRedirect();
});

it('should show the requirement form to a logged in customer', function (): void {
    $this->loginAsCustomer();

    $this->get(route('shop.requirements.create'))
        ->assertOk()
        ->assertSee('name="title"', false);
});

// ============================================================================
// Submission
// ============================================================================

it('should store a submitted requirement for the logged in customer', function (): void {
    $customer = $this->loginAsCustomer();

    $this->post(route('shop.requirements.store'), [
        'title' => '100 bags of cement',
        'locality' => 'Khatima',
        'quantity' => '100 bags',
    ]);

    $quoteRequest = QuoteRequest::query()->where('customer_id', $customer->id)->firstOrFail();

    expect($quoteRequest->title)->toBe('100 bags of cement')
        ->and($quoteRequest->status)->toBe(RequestStatus::SUBMITTED);
});

it('should reject a requirement without a title', function (): void {
    $this->loginAsCustomer();

    $this->post(route('shop.requirements.store'), [
        'locality' => 'Khatima',
    ])->assertSessionHasErrors('title');

    expect(QuoteRequest::query()->count())->toBe(0);
});

it('should store uploaded attachments on the public disk', function (): void {
    Storage::fake('public');

    $customer = $this->loginAsCustomer();

    $this->post(route('shop.requirements.store'), [
        'title' => 'Roof repair',
        'locality' => 'Khatima',
        'attachments' => [UploadedFile::fake()->image('roof.jpg')],
    ]);

    $quoteRequest = QuoteRequest::query()->where('customer_id', $customer->id)->firstOrFail();
    $attachment = QuoteAttachment::query()->where('request_id', $quoteRequest->id)->firstOrFail();

    expect($attachment->original_name)->toBe('roof.jpg');

    Storage::disk('public')->assertExists($attachment->path);
});

it('should reject an attachment that is not an allowed file type', function (): void {
    Storage::fake('public');

    $this->loginAsCustomer();

    $this->post(route('shop.requirements.store'), [
        'title' => 'Roof repair',
        'locality' => 'Khatima',
        'attachments' => [UploadedFile::fake()->create('script.exe', 10)],
    ])->assertSessionHasErrors('attachments.0');

    expect(QuoteRequest::query()->count())->toBe(0);
});

// ============================================================================
// Ownership
// ============================================================================

it('should show a customer their own requirement', function (): void {
    $customer = $this->loginAsCustomer();

    $quoteRequest = QuoteRequest::query()->create([
        'uuid' => (string) Str::uuid(),
        'customer_id' => $customer->id,
        'title' => 'Own requirement',
        'locality' => 'Khatima',
        'status' => RequestStatus::SUBMITTED,
    ]);

    $this->get(route('shop.requirements.show', $quoteRequest->uuid))
        ->assertOk()
        ->assertSee('Own requirement');
});

it('should hide another customer\'s requirement', function (): void {
    $owner = $this->loginAsCustomer();

    $quoteRequest = QuoteRequest::query()->create([
        'uuid' => (string) Str::uuid(),
        'customer_id' => $owner->id,
        'title' => 'Private requirement',
        'locality' => 'Khatima',
        'status' => RequestStatus::SUBMITTED,
    ]);

    $this->loginAsCustomer();

    $this->get(route('shop.requirements.show', $quoteRequest->uuid))->assertNotFound();
});
