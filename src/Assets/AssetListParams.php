<?php

declare(strict_types=1);

namespace Chunkify\Assets;

use Chunkify\Assets\AssetListParams\Created;
use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Concerns\SdkParams;
use Chunkify\Core\Contracts\BaseModel;

/**
 * List Assets in the Project, newest first by default. Filter by status, Source, Storage, metadata, or creation date, and search by ID or title.
 *
 * @see Chunkify\Services\AssetsService::list()
 *
 * @phpstan-import-type CreatedShape from \Chunkify\Assets\AssetListParams\Created
 *
 * @phpstan-type AssetListParamsShape = array{
 *   created?: null|Created|CreatedShape,
 *   limit?: int|null,
 *   metadata?: list<string>|null,
 *   offset?: int|null,
 *   search?: string|null,
 *   sourceID?: string|null,
 *   status?: null|AssetStatus|value-of<AssetStatus>,
 *   storageID?: string|null,
 *   uploadLinkID?: string|null,
 * }
 */
final class AssetListParams implements BaseModel
{
    /** @use SdkModel<AssetListParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Optional]
    public ?Created $created;

    /**
     * Maximum number of Assets to return.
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
     * Number of Assets to skip.
     */
    #[Optional]
    public ?int $offset;

    /**
     * Case-insensitive search of Asset IDs and titles.
     */
    #[Optional]
    public ?string $search;

    /**
     * Filter Assets linked to this Source. Omit to include Assets from all Sources in the Project.
     */
    #[Optional]
    public ?string $sourceID;

    /**
     * Filter by Asset status.
     *
     * @var value-of<AssetStatus>|null $status
     */
    #[Optional(enum: AssetStatus::class)]
    public ?string $status;

    /**
     * Filter by output Storage ID.
     */
    #[Optional]
    public ?string $storageID;

    /**
     * Filter Assets created through this upload link.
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
     * @param AssetStatus|value-of<AssetStatus>|null $status
     */
    public static function with(
        Created|array|null $created = null,
        ?int $limit = null,
        ?array $metadata = null,
        ?int $offset = null,
        ?string $search = null,
        ?string $sourceID = null,
        AssetStatus|string|null $status = null,
        ?string $storageID = null,
        ?string $uploadLinkID = null,
    ): self {
        $self = new self;

        null !== $created && $self['created'] = $created;
        null !== $limit && $self['limit'] = $limit;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $offset && $self['offset'] = $offset;
        null !== $search && $self['search'] = $search;
        null !== $sourceID && $self['sourceID'] = $sourceID;
        null !== $status && $self['status'] = $status;
        null !== $storageID && $self['storageID'] = $storageID;
        null !== $uploadLinkID && $self['uploadLinkID'] = $uploadLinkID;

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
     * Maximum number of Assets to return.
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
     * Number of Assets to skip.
     */
    public function withOffset(int $offset): self
    {
        $self = clone $this;
        $self['offset'] = $offset;

        return $self;
    }

    /**
     * Case-insensitive search of Asset IDs and titles.
     */
    public function withSearch(string $search): self
    {
        $self = clone $this;
        $self['search'] = $search;

        return $self;
    }

    /**
     * Filter Assets linked to this Source. Omit to include Assets from all Sources in the Project.
     */
    public function withSourceID(string $sourceID): self
    {
        $self = clone $this;
        $self['sourceID'] = $sourceID;

        return $self;
    }

    /**
     * Filter by Asset status.
     *
     * @param AssetStatus|value-of<AssetStatus> $status
     */
    public function withStatus(AssetStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Filter by output Storage ID.
     */
    public function withStorageID(string $storageID): self
    {
        $self = clone $this;
        $self['storageID'] = $storageID;

        return $self;
    }

    /**
     * Filter Assets created through this upload link.
     */
    public function withUploadLinkID(string $uploadLinkID): self
    {
        $self = clone $this;
        $self['uploadLinkID'] = $uploadLinkID;

        return $self;
    }
}
