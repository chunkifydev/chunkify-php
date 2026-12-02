<?php

declare(strict_types=1);

namespace Chunkify\Uploads;

use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;
use Chunkify\Uploads\UploadCompleteResponse\Data;

/**
 * @phpstan-import-type DataShape from \Chunkify\Uploads\UploadCompleteResponse\Data
 *
 * @phpstan-type UploadCompleteResponseShape = array{
 *   data: Data|DataShape, status: 'success'
 * }
 */
final class UploadCompleteResponse implements BaseModel
{
    /** @use SdkModel<UploadCompleteResponseShape> */
    use SdkModel;

    /**
     * Status indicates the response status "success".
     *
     * @var 'success' $status
     */
    #[Required]
    public string $status = 'success';

    /**
     * Data contains the completed Upload.
     */
    #[Required]
    public Data $data;

    /**
     * `new UploadCompleteResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UploadCompleteResponse::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UploadCompleteResponse)->withData(...)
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
     * @param Data|DataShape $data
     */
    public static function with(Data|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * Data contains the completed Upload.
     *
     * @param Data|DataShape $data
     */
    public function withData(Data|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * Status indicates the response status "success".
     *
     * @param 'success' $status
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }
}
