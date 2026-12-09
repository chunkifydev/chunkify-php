<?php

declare(strict_types=1);

namespace Chunkify\UploadLinks;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Concerns\SdkParams;
use Chunkify\Core\Contracts\BaseModel;
use Chunkify\Core\Omit;

/**
 * Update an upload link's settings. Changes apply to new uploads; uploads already started are not affected.
 *
 * @see Chunkify\Services\UploadLinksService::update()
 *
 * @phpstan-type UploadLinkUpdateParamsShape = array{
 *   allowedOrigins?: list<string>|null,
 *   enabled?: bool|null,
 *   expiresAt?: \DateTimeInterface|null,
 *   holdForReview?: bool|null,
 *   maxDurationSeconds?: int|null,
 *   maxFileSizeBytes?: int|null,
 *   maxUploads?: int|null,
 *   name?: string|null,
 *   uploadsPerDay?: int|null,
 *   uploadsPerHour?: int|null,
 * }
 */
final class UploadLinkUpdateParams implements BaseModel
{
    /** @use SdkModel<UploadLinkUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * AllowedOrigins specifies the websites that can use the upload link, as origins such as https://example.com.
     * Provide 1 to 20 origins, without a path. Each subdomain and port is a separate origin.
     * Origins must use HTTPS, except localhost.
     * Requests from other websites are refused. This limits reuse of the link and is not an access control.
     *
     * @var list<string>|null $allowedOrigins
     */
    #[Optional('allowed_origins', list: 'string')]
    public ?array $allowedOrigins;

    /**
     * Enabled specifies whether the upload link accepts new uploads.
     */
    #[Optional]
    public ?bool $enabled;

    /**
     * ExpiresAt specifies when the upload link stops accepting uploads. Set null to remove the expiry.
     */
    #[Optional('expires_at', nullable: true)]
    public ?\DateTimeInterface $expiresAt;

    /**
     * HoldForReview specifies whether Assets created through the link start with public playback off, so their embed does not play until you turn public playback on. Changing it does not affect Assets already created.
     */
    #[Optional('hold_for_review')]
    public ?bool $holdForReview;

    /**
     * MaxDurationSeconds specifies the longest video the upload link accepts, in seconds.
     * The duration is checked when the upload completes; a longer video fails the upload and no Asset is created. Set null to remove the limit.
     */
    #[Optional('max_duration_seconds', nullable: true)]
    public ?int $maxDurationSeconds;

    /**
     * MaxFileSizeBytes specifies the largest file the upload link accepts, in bytes.
     * Defaults to the plan's file size limit, which always applies. Set null to remove the limit.
     */
    #[Optional('max_file_size_bytes', nullable: true)]
    public ?int $maxFileSizeBytes;

    /**
     * MaxUploads specifies the total number of uploads the link accepts over its lifetime. Set null to remove the limit.
     */
    #[Optional('max_uploads', nullable: true)]
    public ?int $maxUploads;

    /**
     * Name specifies a label for the upload link, shown in the dashboard.
     * Use 1 to 128 characters.
     */
    #[Optional]
    public ?string $name;

    /**
     * UploadsPerDay specifies how many uploads the link accepts in any 24-hour period.
     * Accepts 1 to 100000.
     */
    #[Optional('uploads_per_day')]
    public ?int $uploadsPerDay;

    /**
     * UploadsPerHour specifies how many uploads the link accepts in any one-hour period.
     * Accepts 1 to 10000.
     */
    #[Optional('uploads_per_hour')]
    public ?int $uploadsPerHour;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $allowedOrigins
     */
    public static function with(
        ?array $allowedOrigins = null,
        ?bool $enabled = null,
        \DateTimeInterface|Omit|null $expiresAt = Omit::Value,
        ?bool $holdForReview = null,
        int|Omit|null $maxDurationSeconds = Omit::Value,
        int|Omit|null $maxFileSizeBytes = Omit::Value,
        int|Omit|null $maxUploads = Omit::Value,
        ?string $name = null,
        ?int $uploadsPerDay = null,
        ?int $uploadsPerHour = null,
    ): self {
        $self = new self;

        null !== $allowedOrigins && $self['allowedOrigins'] = $allowedOrigins;
        null !== $enabled && $self['enabled'] = $enabled;
        Omit::Value !== $expiresAt && $self['expiresAt'] = $expiresAt;
        null !== $holdForReview && $self['holdForReview'] = $holdForReview;
        Omit::Value !== $maxDurationSeconds && $self['maxDurationSeconds'] = $maxDurationSeconds;
        Omit::Value !== $maxFileSizeBytes && $self['maxFileSizeBytes'] = $maxFileSizeBytes;
        Omit::Value !== $maxUploads && $self['maxUploads'] = $maxUploads;
        null !== $name && $self['name'] = $name;
        null !== $uploadsPerDay && $self['uploadsPerDay'] = $uploadsPerDay;
        null !== $uploadsPerHour && $self['uploadsPerHour'] = $uploadsPerHour;

        return $self;
    }

    /**
     * AllowedOrigins specifies the websites that can use the upload link, as origins such as https://example.com.
     * Provide 1 to 20 origins, without a path. Each subdomain and port is a separate origin.
     * Origins must use HTTPS, except localhost.
     * Requests from other websites are refused. This limits reuse of the link and is not an access control.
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
     * Enabled specifies whether the upload link accepts new uploads.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * ExpiresAt specifies when the upload link stops accepting uploads. Set null to remove the expiry.
     */
    public function withExpiresAt(?\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * HoldForReview specifies whether Assets created through the link start with public playback off, so their embed does not play until you turn public playback on. Changing it does not affect Assets already created.
     */
    public function withHoldForReview(bool $holdForReview): self
    {
        $self = clone $this;
        $self['holdForReview'] = $holdForReview;

        return $self;
    }

    /**
     * MaxDurationSeconds specifies the longest video the upload link accepts, in seconds.
     * The duration is checked when the upload completes; a longer video fails the upload and no Asset is created. Set null to remove the limit.
     */
    public function withMaxDurationSeconds(?int $maxDurationSeconds): self
    {
        $self = clone $this;
        $self['maxDurationSeconds'] = $maxDurationSeconds;

        return $self;
    }

    /**
     * MaxFileSizeBytes specifies the largest file the upload link accepts, in bytes.
     * Defaults to the plan's file size limit, which always applies. Set null to remove the limit.
     */
    public function withMaxFileSizeBytes(?int $maxFileSizeBytes): self
    {
        $self = clone $this;
        $self['maxFileSizeBytes'] = $maxFileSizeBytes;

        return $self;
    }

    /**
     * MaxUploads specifies the total number of uploads the link accepts over its lifetime. Set null to remove the limit.
     */
    public function withMaxUploads(?int $maxUploads): self
    {
        $self = clone $this;
        $self['maxUploads'] = $maxUploads;

        return $self;
    }

    /**
     * Name specifies a label for the upload link, shown in the dashboard.
     * Use 1 to 128 characters.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * UploadsPerDay specifies how many uploads the link accepts in any 24-hour period.
     * Accepts 1 to 100000.
     */
    public function withUploadsPerDay(int $uploadsPerDay): self
    {
        $self = clone $this;
        $self['uploadsPerDay'] = $uploadsPerDay;

        return $self;
    }

    /**
     * UploadsPerHour specifies how many uploads the link accepts in any one-hour period.
     * Accepts 1 to 10000.
     */
    public function withUploadsPerHour(int $uploadsPerHour): self
    {
        $self = clone $this;
        $self['uploadsPerHour'] = $uploadsPerHour;

        return $self;
    }
}
