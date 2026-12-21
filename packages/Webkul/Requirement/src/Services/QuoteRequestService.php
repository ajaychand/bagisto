<?php

namespace Webkul\Requirement\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Webkul\Requirement\Contracts\QuoteRequest;
use Webkul\Requirement\Enums\RequestStatus;
use Webkul\Requirement\Repositories\QuoteAttachmentRepository;
use Webkul\Requirement\Repositories\QuoteRequestRepository;

class QuoteRequestService
{
    /**
     * Create a service instance with its repositories.
     */
    public function __construct(
        protected QuoteRequestRepository $requests,
        protected QuoteAttachmentRepository $attachments,
    ) {}

    /**
     * Save a customer's requirement and its attachments in one transaction.
     *
     * @param  array<string, mixed>  $data
     * @param  UploadedFile[]  $files
     */
    public function submit(int $customerId, array $data, array $files = []): QuoteRequest
    {
        return DB::transaction(function () use ($customerId, $data, $files) {
            $request = $this->requests->create([
                'uuid' => (string) Str::uuid(),
                'customer_id' => $customerId,
                'category_id' => $data['category_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'locality' => $data['locality'],
                'quantity' => $data['quantity'] ?? null,
                'needed_by' => $data['needed_by'] ?? null,
                'status' => RequestStatus::SUBMITTED,
            ]);

            foreach ($files as $file) {
                $this->attachments->create([
                    'request_id' => $request->id,
                    'path' => Storage::disk('public')->putFile("requirements/{$request->uuid}", $file),
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]);
            }

            return $request;
        });
    }
}
