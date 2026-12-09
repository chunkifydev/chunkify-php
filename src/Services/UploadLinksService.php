<?php

declare(strict_types=1);

namespace Chunkify\Services;

use Chunkify\Client;
use Chunkify\Core\Exceptions\APIException;
use Chunkify\Core\Omit;
use Chunkify\Core\Util;
use Chunkify\PaginatedResults;
use Chunkify\RequestOptions;
use Chunkify\ServiceContracts\UploadLinksContract;
use Chunkify\UploadLinks\UploadLink;

/**
 * @phpstan-import-type RequestOpts from \Chunkify\RequestOptions
 */
final class UploadLinksService implements UploadLinksContract
{
    /**
     * @api
     */
    public UploadLinksRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new UploadLinksRawService($client);
    }

    /**
     * @api
     *
     * Create an upload link for the Project. Visitors of the allowed websites can then upload videos through it without an API token, and each upload creates an Asset with the Project's settings.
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
    ): UploadLink {
        $params = [];
        $params['allowedOrigins'] = $allowedOrigins;
        $params['name'] = $name;
        null !== $enabled && $params['enabled'] = $enabled;
        null !== $expiresAt && $params['expiresAt'] = $expiresAt;
        null !== $holdForReview && $params['holdForReview'] = $holdForReview;
        null !== $maxDurationSeconds && $params['maxDurationSeconds'] = $maxDurationSeconds;
        null !== $maxFileSizeBytes && $params['maxFileSizeBytes'] = $maxFileSizeBytes;
        null !== $maxUploads && $params['maxUploads'] = $maxUploads;
        null !== $uploadsPerDay && $params['uploadsPerDay'] = $uploadsPerDay;
        null !== $uploadsPerHour && $params['uploadsPerHour'] = $uploadsPerHour;

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieve an upload link with its limits and the number of uploads it has started.
     *
     * @param string $uploadLinkID ID of the upload link
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $uploadLinkID,
        RequestOptions|array|null $requestOptions = null
    ): UploadLink {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($uploadLinkID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update an upload link's settings. Changes apply to new uploads; uploads already started are not affected.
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
    ): mixed {
        $params = [];
        null !== $allowedOrigins && $params['allowedOrigins'] = $allowedOrigins;
        null !== $enabled && $params['enabled'] = $enabled;
        Omit::Value !== $expiresAt && $params['expiresAt'] = $expiresAt;
        null !== $holdForReview && $params['holdForReview'] = $holdForReview;
        Omit::Value !== $maxDurationSeconds && $params['maxDurationSeconds'] = $maxDurationSeconds;
        Omit::Value !== $maxFileSizeBytes && $params['maxFileSizeBytes'] = $maxFileSizeBytes;
        Omit::Value !== $maxUploads && $params['maxUploads'] = $maxUploads;
        null !== $name && $params['name'] = $name;
        null !== $uploadsPerDay && $params['uploadsPerDay'] = $uploadsPerDay;
        null !== $uploadsPerHour && $params['uploadsPerHour'] = $uploadsPerHour;

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($uploadLinkID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the upload links in the Project, newest first.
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
    ): PaginatedResults {
        $params = Util::removeNulls(['limit' => $limit, 'offset' => $offset]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete an upload link. Its URL stops accepting uploads immediately. Assets and Uploads already created through it are kept.
     *
     * @param string $uploadLinkID ID of the upload link
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $uploadLinkID,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($uploadLinkID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
