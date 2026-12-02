<?php

declare(strict_types=1);

namespace Chunkify\Uploads;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;

/**
 * UploadCompletion identifies a completed Upload and the media it created. Read the Upload with its id for the remaining fields.
 *
 * @phpstan-type UploadCompletionShape = array{
 *   id: string, sourceID: string, status: 'completed', assetID?: string|null
 * }
 */
final class UploadCompletion implements BaseModel
{
    /** @use SdkModel<UploadCompletionShape> */
    use SdkModel;

    /**
     * Status is always "completed".
     *
     * @var 'completed' $status
     */
    #[Required]
    public string $status = 'completed';

    /**
     * Id is the identifier of the completed Upload.
     */
    #[Required]
    public string $id;

    /**
     * SourceId is the id of the Source created from the Upload.
     */
    #[Required('source_id')]
    public string $sourceID;

    /**
     * AssetId is the id of the Asset created from the Upload.
     * Present when the Upload was created with create_asset, until that Asset is deleted.
     */
    #[Optional('asset_id')]
    public ?string $assetID;

    /**
     * `new UploadCompletion()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UploadCompletion::with(id: ..., sourceID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UploadCompletion)->withID(...)->withSourceID(...)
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
     */
    public static function with(
        string $id,
        string $sourceID,
        ?string $assetID = null
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['sourceID'] = $sourceID;

        null !== $assetID && $self['assetID'] = $assetID;

        return $self;
    }

    /**
     * Id is the identifier of the completed Upload.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * SourceId is the id of the Source created from the Upload.
     */
    public function withSourceID(string $sourceID): self
    {
        $self = clone $this;
        $self['sourceID'] = $sourceID;

        return $self;
    }

    /**
     * Status is always "completed".
     *
     * @param 'completed' $status
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * AssetId is the id of the Asset created from the Upload.
     * Present when the Upload was created with create_asset, until that Asset is deleted.
     */
    public function withAssetID(string $assetID): self
    {
        $self = clone $this;
        $self['assetID'] = $assetID;

        return $self;
    }
}
