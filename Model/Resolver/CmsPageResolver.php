<?php
/**
 * Digital Spyders - OpenGraph Plus
 *
 * @category  DigitalSpyders
 * @package   DigitalSpyders_OpenGraphPlus
 * @author    Digital Spyders Development Team
 * @copyright Copyright (c) 2026 Digital Spyders
 */

declare(strict_types=1);

namespace DigitalSpyders\OpenGraphPlus\Model\Resolver;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use Magento\Cms\Api\PageRepositoryInterface;
use Magento\Cms\Helper\Page as CmsPageHelper;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Resolves OG metadata for CMS pages.
 */
class CmsPageResolver extends AbstractResolver
{
    /**
     * @var PageRepositoryInterface
     */
    private $pageRepository;

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @var \Magento\Cms\Api\Data\PageInterface|null
     */
    private $page;

    /**
     * @param \DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface $metadataRepository
     * @param \DigitalSpyders\OpenGraphPlus\Model\Config $config
     * @param StoreManagerInterface $storeManager
     * @param RequestInterface $request
     * @param UrlInterface $urlBuilder
     * @param PageRepositoryInterface $pageRepository
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        \DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface $metadataRepository,
        \DigitalSpyders\OpenGraphPlus\Model\Config $config,
        StoreManagerInterface $storeManager,
        RequestInterface $request,
        UrlInterface $urlBuilder,
        PageRepositoryInterface $pageRepository,
        ScopeConfigInterface $scopeConfig
    ) {
        parent::__construct($metadataRepository, $config, $storeManager, $request, $urlBuilder);
        $this->pageRepository = $pageRepository;
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityType(): string
    {
        return MetadataInterface::ENTITY_TYPE_CMS_PAGE;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityId(): int
    {
        $id = $this->request->getParam('page_id');
        if (!$id) {
            $id = $this->request->getParam('id');
        }
        if (!$id) {
            // On the homepage (cms_index_index) the page ID is not set as a
            // request parameter — look it up from the store config.
            $id = $this->scopeConfig->getValue(
                CmsPageHelper::XML_PATH_HOME_PAGE,
                ScopeInterface::SCOPE_STORE
            );
        }
        if (!$id) {
            return 0;
        }
        // The config value (and sometimes the request param) may be a string
        // identifier (e.g. "new-home") rather than a numeric ID. Resolve it to
        // the actual numeric page ID so metadata lookups work correctly.
        if (!is_numeric($id)) {
            try {
                $page = $this->pageRepository->getById($id);
                return (int) $page->getId();
            } catch (NoSuchEntityException $e) {
                return 0;
            }
        }
        return (int) $id;
    }

    /**
     * Get the current CMS page.
     *
     * @return \Magento\Cms\Api\Data\PageInterface|null
     */
    private function getPage(): ?\Magento\Cms\Api\Data\PageInterface
    {
        if ($this->page === null) {
            $id = $this->getEntityId();
            if ($id === 0) {
                return null;
            }
            try {
                $this->page = $this->pageRepository->getById($id);
            } catch (NoSuchEntityException $e) {
                $this->page = null;
            }
        }
        return $this->page;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityName(): ?string
    {
        $page = $this->getPage();
        if (!$page) {
            return null;
        }
        $title = $page->getTitle();
        return $title ?: null;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityDescription(): ?string
    {
        $page = $this->getPage();
        if (!$page) {
            return null;
        }
        $metaDescription = $page->getMetaDescription();
        if ($metaDescription) {
            return (string) $metaDescription;
        }
        $content = $page->getContent();
        if ($content) {
            $text = strip_tags((string) $content);
            return mb_substr($text, 0, 160);
        }
        return null;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityImage(): ?string
    {
        // CMS pages have no default image — relies on module config fallback.
        return null;
    }

    /**
     * @inheritDoc
     */
    protected function getCanonicalUrl(): ?string
    {
        $page = $this->getPage();
        if (!$page) {
            return null;
        }
        try {
            $store = $this->storeManager->getStore();
            $baseUrl = $store->getBaseUrl();
            $identifier = $page->getIdentifier();
            // The homepage page should canonicalize to the base URL, not
            // base URL + identifier (e.g. "new-home").
            $homePageIdentifier = $this->scopeConfig->getValue(
                CmsPageHelper::XML_PATH_HOME_PAGE,
                ScopeInterface::SCOPE_STORE
            );
            if ($identifier === $homePageIdentifier || $identifier === 'home') {
                return $baseUrl;
            }
            return $baseUrl . $identifier;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * @inheritDoc
     */
    protected function getOgType(): string
    {
        return 'article';
    }

    /**
     * @inheritDoc
     */
    protected function resolveExtraFields(ResolvedMetadata $metadata, int $storeId): void
    {
        $page = $this->getPage();
        if (!$page) {
            return;
        }

        $createdAt = $page->getCreationTime();
        if ($createdAt) {
            $metadata->set('article_published_time', (string) $createdAt);
        }
        $updatedAt = $page->getUpdateTime();
        if ($updatedAt) {
            $metadata->set('article_modified_time', (string) $updatedAt);
        }
    }
}
