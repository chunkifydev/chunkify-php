<?php

declare(strict_types=1);

namespace Chunkify\UploadLinks;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Concerns\SdkParams;
use Chunkify\Core\Contracts\BaseModel;

/**
 * Create an upload link for the Project. Visitors of the allowed websites can then upload videos through it without an API token, and each upload creates an Asset with the Project's settings.
 *
 * @see Chunkify\Services\UploadLinksService::create()
 *
 * @phpstan-type UploadLinkCreateParamsShape = array{
 *   allowedOrigins: list<string>,
 *   name: string,
 *   enabled?: bool|null,
 *   expiresAt?: \DateTimeInterface|null,
 *   holdForReview?: bool|null,
 *   maxDurationSeconds?: int|null,
 *   maxFileSizeBytes?: int|null,
 *   maxUploads?: int|null,
 *   uploadsPerDay?: int|null,
 *   uploadsPerHour?: int|null,
 * }
 */
final class UploadLinkCreateParams implements BaseModel
{
    /** @use SdkModel<UploadLinkCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * AllowedOrigins specifies the websites that can use the upload link, as origins such as https://example.com.
     * Provide 1 to 20 origins, without a path. Each subdomain and port is a separate origin.
     * Origins must use HTTPS, except localhost.
     * Requests from other websites are refused. This limits reuse of the link and is not an access control.
     *
     * @var list<string> $allowedOrigins
     */
    #[Required('allowed_origins', list: 'string')]
    public array $allowedOrigins;

    /**
     * Name specifies a label for the upload link, shown in the dashboard.
     * Use 1 to 128 characters.
     */
    #[Required]
    public string $name;

    /**
     * Enabled specifies whether the upload link accepts new uploads. Defaults to true.
     */
    #[Optional]
    public ?bool $enabled;

    /**
     * ExpiresAt specifies when the upload link stops accepting uploads. Omit for a link that does not expire.
     */
    #[Optional('expires_at')]
    public ?\DateTimeInterface $expiresAt;

    /**
     * HoldForReview specifies whether Assets created through the link start with public playback off, so their embed does not play until you turn public playback on. Defaults to false.
     */
    #[Optional('hold_for_review')]
    public ?bool $holdForReview;

    /**
     * MaxDurationSeconds specifies the longest video the upload link accepts, in seconds.
     * The duration is checked when the upload completes; a longer video fails the upload and no Asset is created.
     */
    #[Optional('max_duration_seconds')]
    public ?int $maxDurationSeconds;

    /**
     * MaxFileSizeBytes specifies the largest file the upload link accepts, in bytes.
     * Defaults to the plan's file size limit, which always applies.
     */
    #[Optional('max_file_size_bytes')]
    public ?int $maxFileSizeBytes;

    /**
     * MaxUploads specifies the total number of uploads the link accepts over its lifetime. Omit for no total limit.
     */
    #[Optional('max_uploads')]
    public ?int $maxUploads;

    /**
     * UploadsPerDay specifies how many uploads the link accepts in any 24-hour period.
     * Accepts 1 to 100000. Defaults to 50.
     */
    #[Optional('uploads_per_day')]
    public ?int $uploadsPerDay;

    /**
     * UploadsPerHour specifies how many uploads the link accepts in any one-hour period.
     * Accepts 1 to 10000. Defaults to 10.
     */
    #[Optional('uploads_per_hour')]
    public ?int $uploadsPerHour;

    /**
     * `new UploadLinkCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UploadLinkCreateParams::with(allowedOrigins: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UploadLinkCreateParams)->withAllowedOrigins(...)->withName(...)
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
        array $allowedOrigins,
        string $name,
        ?bool $enabled = null,
        ?\DateTimeInterface $expiresAt = null,
        ?bool $holdForReview = null,
        ?int $maxDurationSeconds = null,
        ?int $maxFileSizeBytes = null,
        ?int $maxUploads = null,
        ?int $uploadsPerDay = null,
        ?int $uploadsPerHour = null,
    ): self {
        $self = new self;

        $self['allowedOrigins'] = $allowedOrigins;
        $self['name'] = $name;

        null !== $enabled && $self['enabled'] = $enabled;
        null !== $expiresAt && $self['expiresAt'] = $expiresAt;
        null !== $holdForReview && $self['holdForReview'] = $holdForReview;
        null !== $maxDurationSeconds && $self['maxDurationSeconds'] = $maxDurationSeconds;
        null !== $maxFileSizeBytes && $self['maxFileSizeBytes'] = $maxFileSizeBytes;
        null !== $maxUploads && $self['maxUploads'] = $maxUploads;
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
     * Enabled specifies whether the upload link accepts new uploads. Defaults to true.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * ExpiresAt specifies when the upload link stops accepting uploads. Omit for a link that does not expire.
     */
    public function withExpiresAt(\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * HoldForReview specifies whether Assets created through the link start with public playback off, so their embed does not play until you turn public playback on. Defaults to false.
     */
    public function withHoldForReview(bool $holdForReview): self
    {
        $self = clone $this;
        $self['holdForReview'] = $holdForReview;

        return $self;
    }

    /**
     * MaxDurationSeconds specifies the longest video the upload link accepts, in seconds.
     * The duration is checked when the upload completes; a longer video fails the upload and no Asset is created.
     */
    public function withMaxDurationSeconds(int $maxDurationSeconds): self
    {
        $self = clone $this;
        $self['maxDurationSeconds'] = $maxDurationSeconds;

        return $self;
    }

    /**
     * MaxFileSizeBytes specifies the largest file the upload link accepts, in bytes.
     * Defaults to the plan's file size limit, which always applies.
     */
    public function withMaxFileSizeBytes(int $maxFileSizeBytes): self
    {
        $self = clone $this;
        $self['maxFileSizeBytes'] = $maxFileSizeBytes;

        return $self;
    }

    /**
     * MaxUploads specifies the total number of uploads the link accepts over its lifetime. Omit for no total limit.
     */
    public function withMaxUploads(int $maxUploads): self
    {
        $self = clone $this;
        $self['maxUploads'] = $maxUploads;

        return $self;
    }

    /**
     * UploadsPerDay specifies how many uploads the link accepts in any 24-hour period.
     * Accepts 1 to 100000. Defaults to 50.
     */
    public function withUploadsPerDay(int $uploadsPerDay): self
    {
        $self = clone $this;
        $self['uploadsPerDay'] = $uploadsPerDay;

        return $self;
    }

    /**
     * UploadsPerHour specifies how many uploads the link accepts in any one-hour period.
     * Accepts 1 to 10000. Defaults to 10.
     */
    public function withUploadsPerHour(int $uploadsPerHour): self
    {
        $self = clone $this;
        $self['uploadsPerHour'] = $uploadsPerHour;

        return $self;
    }
}
