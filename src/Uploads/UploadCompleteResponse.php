<?php

declare(strict_types=1);

namespace Chunkify\Uploads;

use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type UploadCompletionShape from \Chunkify\Uploads\UploadCompletion
 *
 * @phpstan-type UploadCompleteResponseShape = array{
 *   data: UploadCompletion|UploadCompletionShape, status: 'success'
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
    public UploadCompletion $data;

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
     * @param UploadCompletion|UploadCompletionShape $data
     */
    public static function with(UploadCompletion|array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * Data contains the completed Upload.
     *
     * @param UploadCompletion|UploadCompletionShape $data
     */
    public function withData(UploadCompletion|array $data): self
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
