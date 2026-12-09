<?php

declare(strict_types=1);

namespace Chunkify\Services;

use Chunkify\Client;
use Chunkify\Core\Contracts\BaseResponse;
use Chunkify\Core\Exceptions\APIException;
use Chunkify\PaginatedResults;
use Chunkify\RequestOptions;
use Chunkify\ServiceContracts\UploadLinksRawContract;
use Chunkify\UploadLinks\UploadLink;
use Chunkify\UploadLinks\UploadLinkCreateParams;
use Chunkify\UploadLinks\UploadLinkListParams;
use Chunkify\UploadLinks\UploadLinkUpdateParams;

/**
 * @phpstan-import-type RequestOpts from \Chunkify\RequestOptions
 */
final class UploadLinksRawService implements UploadLinksRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create an upload link for the Project. Visitors of the allowed websites can then upload videos through it without an API token, and each upload creates an Asset with the Project's settings.
     *
     * @param array{
     *   allowedOrigins: list<string>,
     *   name: string,
     *   enabled?: bool,
     *   expiresAt?: \DateTimeInterface,
     *   holdForReview?: bool,
     *   maxDurationSeconds?: int,
     *   maxFileSizeBytes?: int,
     *   maxUploads?: int,
     *   uploadsPerDay?: int,
     *   uploadsPerHour?: int,
     * }|UploadLinkCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UploadLink>
     *
     * @throws APIException
     */
    public function create(
        array|UploadLinkCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UploadLinkCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'upload-links',
            body: (object) $parsed,
            unwrap: 'data',
            options: $options,
            convert: UploadLink::class,
            security: ['projectAccessToken' => true],
        );
    }

    /**
     * @api
     *
     * Retrieve an upload link with its limits and the number of uploads it has started.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['upload-links/%1$s', $uploadLinkID],
            unwrap: 'data',
            options: $requestOptions,
            convert: UploadLink::class,
            security: ['projectAccessToken' => true],
        );
    }

    /**
     * @api
     *
     * Update an upload link's settings. Changes apply to new uploads; uploads already started are not affected.
     *
     * @param string $uploadLinkID ID of the upload link
     * @param array{
     *   allowedOrigins?: list<string>,
     *   enabled?: bool,
     *   expiresAt?: \DateTimeInterface|null,
     *   holdForReview?: bool,
     *   maxDurationSeconds?: int|null,
     *   maxFileSizeBytes?: int|null,
     *   maxUploads?: int|null,
     *   name?: string,
     *   uploadsPerDay?: int,
     *   uploadsPerHour?: int,
     * }|UploadLinkUpdateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = UploadLinkUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['upload-links/%1$s', $uploadLinkID],
            body: (object) $parsed,
            options: $options,
            convert: null,
            security: ['projectAccessToken' => true],
        );
    }

    /**
     * @api
     *
     * List the upload links in the Project, newest first.
     *
     * @param array{limit?: int, offset?: int}|UploadLinkListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PaginatedResults<UploadLink>>
     *
     * @throws APIException
     */
    public function list(
        array|UploadLinkListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UploadLinkListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'upload-links',
            query: $parsed,
            options: $options,
            convert: UploadLink::class,
            page: PaginatedResults::class,
            security: ['projectAccessToken' => true],
        );
    }

    /**
     * @api
     *
     * Delete an upload link. Its URL stops accepting uploads immediately. Assets and Uploads already created through it are kept.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['upload-links/%1$s', $uploadLinkID],
            options: $requestOptions,
            convert: null,
            security: ['projectAccessToken' => true],
        );
    }
}
