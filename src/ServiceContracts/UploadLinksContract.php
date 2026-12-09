<?php

declare(strict_types=1);

namespace Chunkify\ServiceContracts;

use Chunkify\Core\Exceptions\APIException;
use Chunkify\Core\Omit;
use Chunkify\PaginatedResults;
use Chunkify\RequestOptions;
use Chunkify\UploadLinks\UploadLink;

/**
 * @phpstan-import-type RequestOpts from \Chunkify\RequestOptions
 */
interface UploadLinksContract
{
    /**
     * @api
     *
     * @param list<string> $allowedOrigins AllowedOrigins specifies the websites that can use the upload link, as origins such as https://example.com.
     * Provide 1 to 20 origins, without a path. Each subdomain and port is a separate origin.
     * Origins must use HTTPS, except localhost.
     * Requests from other websites are refused. This limits reuse of the link and is not an access control.
     * @param string $name Name specifies a label for the upload link, shown in the dashboard.
     * Use 1 to 128 characters.
     * @param bool $enabled Enabled specifies whether the upload link accepts new uploads. Defaults to true.
     * @param \DateTimeInterface $expiresAt ExpiresAt specifies when the upload link stops accepting uploads. Omit for a link that does not expire.
     * @param bool $holdForReview HoldForReview specifies whether Assets created through the link start with public playback off, so their embed does not play until you turn public playback on. Defaults to false.
     * @param int $maxDurationSeconds MaxDurationSeconds specifies the longest video the upload link accepts, in seconds.
     * The duration is checked when the upload completes; a longer video fails the upload and no Asset is created.
     * @param int $maxFileSizeBytes MaxFileSizeBytes specifies the largest file the upload link accepts, in bytes.
     * Defaults to the plan's file size limit, which always applies.
     * @param int $maxUploads MaxUploads specifies the total number of uploads the link accepts over its lifetime. Omit for no total limit.
     * @param int $uploadsPerDay UploadsPerDay specifies how many uploads the link accepts in any 24-hour period.
     * Accepts 1 to 100000. Defaults to 50.
     * @param int $uploadsPerHour UploadsPerHour specifies how many uploads the link accepts in any one-hour period.
     * Accepts 1 to 10000. Defaults to 10.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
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
        RequestOptions|array|null $requestOptions = null,
    ): UploadLink;

    /**
     * @api
     *
     * @param string $uploadLinkID ID of the upload link
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $uploadLinkID,
        RequestOptions|array|null $requestOptions = null
    ): UploadLink;

    /**
     * @api
     *
     * @param string $uploadLinkID ID of the upload link
     * @param list<string> $allowedOrigins AllowedOrigins specifies the websites that can use the upload link, as origins such as https://example.com.
     * Provide 1 to 20 origins, without a path. Each subdomain and port is a separate origin.
     * Origins must use HTTPS, except localhost.
     * Requests from other websites are refused. This limits reuse of the link and is not an access control.
     * @param bool $enabled enabled specifies whether the upload link accepts new uploads
     * @param \DateTimeInterface|Omit|null $expiresAt ExpiresAt specifies when the upload link stops accepting uploads. Set null to remove the expiry.
     * @param bool $holdForReview HoldForReview specifies whether Assets created through the link start with public playback off, so their embed does not play until you turn public playback on. Changing it does not affect Assets already created.
     * @param int|Omit|null $maxDurationSeconds MaxDurationSeconds specifies the longest video the upload link accepts, in seconds.
     * The duration is checked when the upload completes; a longer video fails the upload and no Asset is created. Set null to remove the limit.
     * @param int|Omit|null $maxFileSizeBytes MaxFileSizeBytes specifies the largest file the upload link accepts, in bytes.
     * Defaults to the plan's file size limit, which always applies. Set null to remove the limit.
     * @param int|Omit|null $maxUploads MaxUploads specifies the total number of uploads the link accepts over its lifetime. Set null to remove the limit.
     * @param string $name Name specifies a label for the upload link, shown in the dashboard.
     * Use 1 to 128 characters.
     * @param int $uploadsPerDay UploadsPerDay specifies how many uploads the link accepts in any 24-hour period.
     * Accepts 1 to 100000.
     * @param int $uploadsPerHour UploadsPerHour specifies how many uploads the link accepts in any one-hour period.
     * Accepts 1 to 10000.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $uploadLinkID,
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
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param int $limit Limit specifies the maximum number of results to return.
     * Accepts 1 to 100. Defaults to 100.
     * @param int $offset Offset specifies the number of results to skip.
     * Must be at least 0. Defaults to 0.
     * @param RequestOpts|null $requestOptions
     *
     * @return PaginatedResults<UploadLink>
     *
     * @throws APIException
     */
    public function list(
        int $limit = 100,
        int $offset = 0,
        RequestOptions|array|null $requestOptions = null,
    ): PaginatedResults;

    /**
     * @api
     *
     * @param string $uploadLinkID ID of the upload link
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $uploadLinkID,
        RequestOptions|array|null $requestOptions = null
    ): mixed;
}
