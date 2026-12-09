<?php

declare(strict_types=1);

namespace Chunkify\UploadLinks;

use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;

/**
 * A public link that lets visitors of your website upload videos to the Project without an API token. Each upload creates an Asset within the link's limits.
 *
 * @phpstan-type UploadLinkShape = array{
 *   id: string,
 *   allowedOrigins: list<string>,
 *   createdAt: \DateTimeInterface,
 *   enabled: bool,
 *   expiresAt: \DateTimeInterface|null,
 *   holdForReview: bool,
 *   maxDurationSeconds: int|null,
 *   maxFileSizeBytes: int|null,
 *   maxUploads: int|null,
 *   name: string,
 *   updatedAt: \DateTimeInterface,
 *   uploadsCount: int,
 *   uploadsPerDay: int,
 *   uploadsPerHour: int,
 * }
 */
final class UploadLink implements BaseModel
{
    /** @use SdkModel<UploadLinkShape> */
    use SdkModel;

    /**
     * Unique upload link ID. The public upload URL ends with this ID.
     */
    #[Required]
    public string $id;

    /**
     * Origins of the websites that can use the upload link, such as https://example.com.
     *
     * @var list<string> $allowedOrigins
     */
    #[Required('allowed_origins', list: 'string')]
    public array $allowedOrigins;

    /**
     * When the upload link was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Whether the upload link accepts new uploads.
     */
    #[Required]
    public bool $enabled;

    /**
     * When the upload link stops accepting uploads, or null if it does not expire.
     */
    #[Required('expires_at')]
    public ?\DateTimeInterface $expiresAt;

    /**
     * Whether Assets created through the link start with public playback off.
     */
    #[Required('hold_for_review')]
    public bool $holdForReview;

    /**
     * Longest accepted video, in seconds, or null when there is no duration limit.
     */
    #[Required('max_duration_seconds')]
    public ?int $maxDurationSeconds;

    /**
     * Largest accepted file, in bytes, or null when only the plan's file size limit applies.
     */
    #[Required('max_file_size_bytes')]
    public ?int $maxFileSizeBytes;

    /**
     * Total uploads accepted over the link's lifetime, or null when there is no total limit.
     */
    #[Required('max_uploads')]
    public ?int $maxUploads;

    /**
     * Label of the upload link.
     */
    #[Required]
    public string $name;

    /**
     * When the upload link was last updated.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * Number of uploads started through the link since it was created.
     */
    #[Required('uploads_count')]
    public int $uploadsCount;

    /**
     * Uploads accepted in any 24-hour period.
     */
    #[Required('uploads_per_day')]
    public int $uploadsPerDay;

    /**
     * Uploads accepted in any one-hour period.
     */
    #[Required('uploads_per_hour')]
    public int $uploadsPerHour;

    /**
     * `new UploadLink()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UploadLink::with(
     *   id: ...,
     *   allowedOrigins: ...,
     *   createdAt: ...,
     *   enabled: ...,
     *   expiresAt: ...,
     *   holdForReview: ...,
     *   maxDurationSeconds: ...,
     *   maxFileSizeBytes: ...,
     *   maxUploads: ...,
     *   name: ...,
     *   updatedAt: ...,
     *   uploadsCount: ...,
     *   uploadsPerDay: ...,
     *   uploadsPerHour: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UploadLink)
     *   ->withID(...)
     *   ->withAllowedOrigins(...)
     *   ->withCreatedAt(...)
     *   ->withEnabled(...)
     *   ->withExpiresAt(...)
     *   ->withHoldForReview(...)
     *   ->withMaxDurationSeconds(...)
     *   ->withMaxFileSizeBytes(...)
     *   ->withMaxUploads(...)
     *   ->withName(...)
     *   ->withUpdatedAt(...)
     *   ->withUploadsCount(...)
     *   ->withUploadsPerDay(...)
     *   ->withUploadsPerHour(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string> $allowedOrigins
     */
    public static function with(
        string $id,
        array $allowedOrigins,
        \DateTimeInterface $createdAt,
        bool $enabled,
        ?\DateTimeInterface $expiresAt,
        bool $holdForReview,
        ?int $maxDurationSeconds,
        ?int $maxFileSizeBytes,
        ?int $maxUploads,
        string $name,
        \DateTimeInterface $updatedAt,
        int $uploadsCount,
        int $uploadsPerDay,
        int $uploadsPerHour,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['allowedOrigins'] = $allowedOrigins;
        $self['createdAt'] = $createdAt;
        $self['enabled'] = $enabled;
        $self['expiresAt'] = $expiresAt;
        $self['holdForReview'] = $holdForReview;
        $self['maxDurationSeconds'] = $maxDurationSeconds;
        $self['maxFileSizeBytes'] = $maxFileSizeBytes;
        $self['maxUploads'] = $maxUploads;
        $self['name'] = $name;
        $self['updatedAt'] = $updatedAt;
        $self['uploadsCount'] = $uploadsCount;
        $self['uploadsPerDay'] = $uploadsPerDay;
        $self['uploadsPerHour'] = $uploadsPerHour;

        return $self;
    }

    /**
     * Unique upload link ID. The public upload URL ends with this ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Origins of the websites that can use the upload link, such as https://example.com.
     *
     * @param list<string> $allowedOrigins
     */
    public function withAllowedOrigins(array $allowedOrigins): self
    {
        $self = clone $this;
        $self['allowedOrigins'] = $allowedOrigins;

        return $self;
    }

    /**
     * When the upload link was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Whether the upload link accepts new uploads.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * When the upload link stops accepting uploads, or null if it does not expire.
     */
    public function withExpiresAt(?\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * Whether Assets created through the link start with public playback off.
     */
    public function withHoldForReview(bool $holdForReview): self
    {
        $self = clone $this;
        $self['holdForReview'] = $holdForReview;

        return $self;
    }

    /**
     * Longest accepted video, in seconds, or null when there is no duration limit.
     */
    public function withMaxDurationSeconds(?int $maxDurationSeconds): self
    {
        $self = clone $this;
        $self['maxDurationSeconds'] = $maxDurationSeconds;

        return $self;
    }

    /**
     * Largest accepted file, in bytes, or null when only the plan's file size limit applies.
     */
    public function withMaxFileSizeBytes(?int $maxFileSizeBytes): self
    {
        $self = clone $this;
        $self['maxFileSizeBytes'] = $maxFileSizeBytes;

        return $self;
    }

    /**
     * Total uploads accepted over the link's lifetime, or null when there is no total limit.
     */
    public function withMaxUploads(?int $maxUploads): self
    {
        $self = clone $this;
        $self['maxUploads'] = $maxUploads;

        return $self;
    }

    /**
     * Label of the upload link.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * When the upload link was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Number of uploads started through the link since it was created.
     */
    public function withUploadsCount(int $uploadsCount): self
    {
        $self = clone $this;
        $self['uploadsCount'] = $uploadsCount;

        return $self;
    }

    /**
     * Uploads accepted in any 24-hour period.
     */
    public function withUploadsPerDay(int $uploadsPerDay): self
    {
        $self = clone $this;
        $self['uploadsPerDay'] = $uploadsPerDay;

        return $self;
    }

    /**
     * Uploads accepted in any one-hour period.
     */
    public function withUploadsPerHour(int $uploadsPerHour): self
    {
        $self = clone $this;
        $self['uploadsPerHour'] = $uploadsPerHour;

        return $self;
    }
}
