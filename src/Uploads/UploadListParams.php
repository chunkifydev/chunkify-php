<?php

declare(strict_types=1);

namespace Chunkify\Uploads;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Concerns\SdkParams;
use Chunkify\Core\Contracts\BaseModel;
use Chunkify\Uploads\UploadListParams\Created;
use Chunkify\Uploads\UploadListParams\Status;

/**
 * List Upload sessions in the Project, newest first by default. Filter by ID, status, Source, Storage, metadata, or creation date, with pagination.
 *
 * @see Chunkify\Services\UploadsService::list()
 *
 * @phpstan-import-type CreatedShape from \Chunkify\Uploads\UploadListParams\Created
 *
 * @phpstan-type UploadListParamsShape = array{
 *   id?: string|null,
 *   created?: null|Created|CreatedShape,
 *   limit?: int|null,
 *   metadata?: list<string>|null,
 *   offset?: int|null,
 *   sourceID?: string|null,
 *   status?: null|Status|value-of<Status>,
 *   storageID?: string|null,
 *   uploadLinkID?: string|null,
 * }
 */
final class UploadListParams implements BaseModel
{
    /** @use SdkModel<UploadListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Filter by upload ID.
     */
    #[Optional]
    public ?string $id;

    #[Optional]
    public ?Created $created;

    /**
     * Pagination limit (max 100).
     */
    #[Optional]
    public ?int $limit;

    /**
     * Filter by metadata. Repeat key:value pairs to match all supplied metadata conditions.
     *
     * @var list<string>|null $metadata
     */
    #[Optional(list: 'string')]
    public ?array $metadata;

    /**
     * Pagination offset.
     */
    #[Optional]
    public ?int $offset;

    /**
     * Filter by source ID.
     */
    #[Optional]
    public ?string $sourceID;

    /**
     * Filter by status (pending, completed, error).
     *
     * @var value-of<Status>|null $status
     */
    #[Optional(enum: Status::class)]
    public ?string $status;

    /**
     * Filter by input Storage ID.
     */
    #[Optional]
    public ?string $storageID;

    /**
     * Filter Uploads started through this upload link.
     */
    #[Optional]
    public ?string $uploadLinkID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Created|CreatedShape|null $created
     * @param list<string>|null $metadata
     * @param Status|value-of<Status>|null $status
     */
    public static function with(
        ?string $id = null,
        Created|array|null $created = null,
        ?int $limit = null,
        ?array $metadata = null,
        ?int $offset = null,
        ?string $sourceID = null,
        Status|string|null $status = null,
        ?string $storageID = null,
        ?string $uploadLinkID = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $created && $self['created'] = $created;
        null !== $limit && $self['limit'] = $limit;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $offset && $self['offset'] = $offset;
        null !== $sourceID && $self['sourceID'] = $sourceID;
        null !== $status && $self['status'] = $status;
        null !== $storageID && $self['storageID'] = $storageID;
        null !== $uploadLinkID && $self['uploadLinkID'] = $uploadLinkID;

        return $self;
    }

    /**
     * Filter by upload ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * @param Created|CreatedShape $created
     */
    public function withCreated(Created|array $created): self
    {
        $self = clone $this;
        $self['created'] = $created;

        return $self;
    }

    /**
     * Pagination limit (max 100).
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Filter by metadata. Repeat key:value pairs to match all supplied metadata conditions.
     *
     * @param list<string> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * Pagination offset.
     */
    public function withOffset(int $offset): self
    {
        $self = clone $this;
        $self['offset'] = $offset;

        return $self;
    }

    /**
     * Filter by source ID.
     */
    public function withSourceID(string $sourceID): self
    {
        $self = clone $this;
        $self['sourceID'] = $sourceID;

        return $self;
    }

    /**
     * Filter by status (pending, completed, error).
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Filter by input Storage ID.
     */
    public function withStorageID(string $storageID): self
    {
        $self = clone $this;
        $self['storageID'] = $storageID;

        return $self;
    }

    /**
     * Filter Uploads started through this upload link.
     */
    public function withUploadLinkID(string $uploadLinkID): self
    {
        $self = clone $this;
        $self['uploadLinkID'] = $uploadLinkID;

        return $self;
    }
}
