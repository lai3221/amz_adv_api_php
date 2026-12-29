<?php

namespace AmazonAdvertisingApi;

use Exception;

/**
 * Trait AssetsRequests
 * Amazon Ads API - Assets
 * Set Client::profileId for profile-scoped requests.
 * @see https://advertising.amazon.com/API/docs/en-us/creative-asset-library
 */
trait AssetsRequests
{
    /**
     * @param string $responseMediaType
     * @param string $requestMediaType
     * @param string|null $accountId
     * @return array
     */
    private function creativeAssetsHeaders(
        string $responseMediaType,
        string $requestMediaType = 'application/json',
        ?string $accountId = null
    ): array
    {
        $headers = [
            'Accept: ' . $responseMediaType,
            'Content-Type: ' . $requestMediaType,
        ];

        if (!is_null($accountId)) {
            $headers[] = 'Amazon-Ads-AccountId: ' . $accountId;
        }

        return $headers;
    }

    /**
     * Retrieves an asset along with its metadata and versions.
     * @see https://advertising.amazon.com/API/docs/en-us/creative-asset-library#tag/Creative-assets/operation/getAsset
     * @param array $data Required assetId; optional version (omit to retrieve all versions).
     * @return array
     * @throws Exception
     */
    public function getAsset(array $data): array
    {
        return $this->operation(
            'assets',
            $data,
            'GET',
            true,
            $this->creativeAssetsHeaders('application/vnd.creativeassetsgetresponse.v3+json')
        );
    }

    /**
     * Registers an uploaded asset with creative assets with optional contextual and tagging information.
     * Call after uploading the file to the URL returned by getUploadLocation().
     * @see https://advertising.amazon.com/API/docs/en-us/creative-asset-library#tag/Creative-assets/operation/registerAsset
     * @param array $data Asset URL, name, type, subtypes and optional contextual metadata.
     * @param string|null $accountId Optional DSP advertiser ID for the Amazon-Ads-AccountId header.
     * @return array
     * @throws Exception
     */
    public function registerAsset(array $data, ?string $accountId = null): array
    {
        return $this->operation(
            'assets/register',
            $data,
            'POST',
            true,
            $this->creativeAssetsHeaders(
                'application/vnd.creativeassetsregisterresponse.v3+json',
                'application/json',
                $accountId
            )
        );
    }

    /**
     * Creates an upload location that accepts a binary PUT and expires in 15 minutes.
     * @see https://advertising.amazon.com/API/docs/en-us/creative-asset-library#tag/Creative-assets/operation/getUploadLocation
     * @param array $data fileName including its extension.
     * @param string|null $accountId Optional DSP advertiser ID for the Amazon-Ads-AccountId header.
     * @return array
     * @throws Exception
     */
    public function getUploadLocation(array $data, ?string $accountId = null): array
    {
        return $this->operation(
            'assets/upload',
            $data,
            'POST',
            true,
            $this->creativeAssetsHeaders(
                'application/vnd.creativeassetsuploadresponse.v3+json',
                'application/json',
                $accountId
            )
        );
    }

    /**
     * Searches assets using optional text, filters, sorting and pagination criteria.
     * @see https://advertising.amazon.com/API/docs/en-us/creative-asset-library#tag/Creative-assets/operation/searchAssets
     * @param array $data Optional text, filterCriteria, sortCriteria and pageCriteria.
     * @return array
     * @throws Exception
     */
    public function searchAssets(array $data = []): array
    {
        // The API requires a JSON body even when all search criteria are omitted.
        if (empty($data)) {
            $data = ['pageCriteria' => ['size' => 25]];
        }

        return $this->operation(
            'assets/search',
            $data,
            'POST',
            true,
            $this->creativeAssetsHeaders('application/vnd.creativeassetssearchassetsresponse.v3+json')
        );
    }

    /**
     * Starts asynchronous registration of a batch of uploaded assets.
     * @see https://advertising.amazon.com/API/docs/en-us/creative-asset-library#tag/Creative-assets/operation/assetsBatchRegister
     * @param array $data assetDetailsList (1-50 items) and optional batchRegistrationContext.
     * @return array
     * @throws Exception
     */
    public function assetsBatchRegister(array $data): array
    {
        return $this->operation(
            'assets/batchRegister',
            $data,
            'POST',
            true,
            $this->creativeAssetsHeaders(
                'application/vnd.assetsbatchregisterresponse.v1+json',
                'application/vnd.assetsbatchregisterrequest.v1+json'
            )
        );
    }

    /**
     * Retrieves batch registration status and per-asset success or failure details.
     * @see https://advertising.amazon.com/API/docs/en-us/creative-asset-library#tag/Creative-assets/operation/getAssetsBatchRegister
     * @param string $requestId Identifier returned by assetsBatchRegister().
     * @return array
     * @throws Exception
     */
    public function getAssetsBatchRegister(string $requestId): array
    {
        return $this->operation(
            'assets/batchRegister/' . rawurlencode($requestId),
            null,
            'GET',
            true,
            $this->creativeAssetsHeaders('application/vnd.creativeassetsgetbatchregisterresponse.v3+json')
        );
    }
}
