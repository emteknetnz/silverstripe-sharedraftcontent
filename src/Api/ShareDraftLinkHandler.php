<?php

namespace SilverStripe\ShareDraftContent\Api;

use DateTimeImmutable;
use SilverStripe\Admin\Api\ApiContext;
use SilverStripe\ShareDraftContent\Models\ShareToken;

/**
 * Makes a share token for the page and answers with its URL and expiry instead of the page.
 */
class ShareDraftLinkHandler
{
    public function handle(ApiContext $context, array $data): array
    {
        $page = $context->getRecord();
        $url = $page->ShareTokenLink();
        $token = ShareToken::get()->filter(['PageID' => $page->ID, 'Token' => basename($url)])->first();
        $expires = (new DateTimeImmutable($token->Created))->modify("+{$token->ValidForDays} days");
        return ['url' => $url, 'expires' => $expires->format('c')];
    }
}
