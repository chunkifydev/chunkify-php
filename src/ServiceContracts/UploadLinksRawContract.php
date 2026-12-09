<?php

declare(strict_types=1);

namespace Chunkify\ServiceContracts;

use Chunkify\Core\Contracts\BaseResponse;
use Chunkify\Core\Exceptions\APIException;
use Chunkify\PaginatedResults;
use Chunkify\RequestOptions;
use Chunkify\UploadLinks\UploadLink;
use Chunkify\UploadLinks\UploadLinkCreateParams;
use Chunkify\UploadLinks\UploadLinkListParams;
use Chunkify\UploadLinks\UploadLinkUpdateParams;

/**
 * @phpstan-import-type RequestOpts from \Chunkify\RequestOptions
 */
interface UploadLinksRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|UploadLinkCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UploadLink>
     *
     * @throws APIException
     */
    public function create(
        array|UploadLinkCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $uploadLinkID ID of the upload link
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UploadLink>
     *
     * @throws APIException
     */
    public function retrieve(
        string $uploadLinkID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $uploadLinkID ID of the upload link
     * @param array<string,mixed>|UploadLinkUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function update(
        string $uploadLinkID,
        array|UploadLinkUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|UploadLinkListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PaginatedResults<UploadLink>>
     *
     * @throws APIException
     */
    public function list(
        array|UploadLinkListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $uploadLinkID ID of the upload link
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $uploadLinkID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse;
}
