<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Endpoint;

class PostWebhooksCommand extends \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Client\BaseEndpoint implements \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Client\Endpoint
{
    /**
     * Receive a MyParcel command (plugin endpoint)
     *
     * MyParcel posts every command to the commandEndpoint that the plugin gave at /connect/start. Run all safeguard checks before acting. Reply within 10 s, preferably 202, and process later.
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\WebhooksCommandPostBody $requestBody
     * @param array{
     *    "Content-Digest": string, //RFC 9530 digest of the raw body: sha-256=:<base64>:.
     *    "Signature": string, //RFC 9421 signature: myparcel=:<base64 r||s>:. See the myparcelSignature security scheme.
     *    "Signature-Input": string, //RFC 9421 signature parameters: one member, label "myparcel".
     * } $headerParameters
     */
    public function __construct(\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\WebhooksCommandPostBody $requestBody, array $headerParameters)
    {
        $this->body = $requestBody;
        $this->headerParameters = $headerParameters;
    }
    use \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/webhooks/command';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\WebhooksCommandPostBody) {
            return [['Content-Type' => ['application/json']], \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['Content-Digest', 'Signature', 'Signature-Input']);
        $optionsResolver->setRequired(['Content-Digest', 'Signature', 'Signature-Input']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('Content-Digest', ['string']);
        $optionsResolver->addAllowedTypes('Signature', ['string']);
        $optionsResolver->addAllowedTypes('Signature-Input', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandUnauthorizedException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandNotFoundException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandRequestTimeoutException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandTooManyRequestsException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandClientErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandServerErrorException
     * @throws \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (401 === $status) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandUnauthorizedException($response);
        }
        if (404 === $status) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandNotFoundException($response);
        }
        if (408 === $status) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandRequestTimeoutException($response);
        }
        if (429 === $status) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandTooManyRequestsException($response);
        }
        if ($status >= 200 && $status <= 299) {
            return null;
        }
        if ($status >= 300 && $status <= 399) {
            return null;
        }
        if ($status >= 400 && $status <= 499) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandClientErrorException($response);
        }
        if ($status >= 500 && $status <= 599) {
            throw new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\PostWebhooksCommandServerErrorException($response);
        }
        throw new \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['myparcelSignature']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}