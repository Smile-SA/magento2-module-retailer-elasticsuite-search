<?php

/**
 * DISCLAIMER
 * Do not edit or add to this file if you wish to upgrade this module to newer
 * versions in the future.
 *
 * @category  Smile
 * @package   Smile\ElasticsuiteRetailer
 * @author    Fanny DECLERCK <fadec@smile.fr>
 * @copyright 2020 Smile
 * @license   Open Software License ("OSL") v. 3.0
 */

declare(strict_types=1);

namespace Smile\ElasticsuiteRetailer\Helper;

use Magento\Framework\App\Helper\AbstractHelper;

/**
 * Elasticsuite Retailer helper.
 *
 * @category Smile
 * @package  Smile\ElasticsuiteRetailer
 * @author   Fanny DECLERCK <fadec@smile.fr>
 */
class Data extends AbstractHelper
{
    /**
     * Retrieve suggest url
     */
    public function getSuggestUrl(): string
    {
        return $this->_getUrl(
            'elasticsuite_retailer/ajax/suggest',
            ['_secure' => $this->_getRequest()->isSecure()]
        );
    }
}
