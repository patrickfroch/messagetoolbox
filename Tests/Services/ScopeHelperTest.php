<?php

/**
 * @since       19.04.2023 - 10:46
 *
 * @author      Patrick Froch <info@easySolutionsIT.de>
 *
 * @see         http://easySolutionsIT.de
 *
 * @copyright   e@sy Solutions IT 2023
 */

declare(strict_types=1);

namespace Esit\Messagetoolbox\Tests\Services;

use Contao\CoreBundle\Routing\ScopeMatcher;
use Esit\Messagetoolbox\Classes\Services\ScopeHelper;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

#[AllowMockObjectsWithoutExpectations]
class ScopeHelperTest extends TestCase
{


    /**
     * @var Request
     */
    private Request $request;


    /**
     * @var RequestStack
     */
    private RequestStack $requestStack;


    /**
     * @var ScopeMatcher
     */
    private ScopeMatcher $scopeMatcher;


    /**
     * @var ScopeHelper
     */
    private ScopeHelper $helper;


    protected function setUp(): void
    {
        $this->request      = $this->getMockBuilder(Request::class)->disableOriginalConstructor()->getMock();
        $this->requestStack = $this->getMockBuilder(RequestStack::class)->disableOriginalConstructor()->getMock();
        $this->scopeMatcher = $this->getMockBuilder(ScopeMatcher::class)->disableOriginalConstructor()->getMock();
        $this->helper       = new ScopeHelper($this->requestStack, $this->scopeMatcher);
    }


    public function testIsBackendReturnFalseIfRequestIsBackend(): void
    {
        $this->requestStack->expects($this->once())->method('getCurrentRequest')->willReturn($this->request);

        $this->scopeMatcher
            ->expects($this->once())
            ->method('isBackendRequest')
            ->with($this->request)
            ->willReturn(true);

        $this->scopeMatcher
            ->expects($this->never())
            ->method('isFrontendRequest');

        $this->assertTrue($this->helper->isBackend());
    }


    public function testIsBackendWillReturnTrueIfRequestIsNull(): void
    {
        $this->requestStack->expects($this->once())->method('getCurrentRequest')->willReturn(null);

        $this->scopeMatcher
            ->expects($this->never())
            ->method('isBackendRequest');

        $this->scopeMatcher
            ->expects($this->never())
            ->method('isFrontendRequest');

        $this->assertFalse($this->helper->isBackend());
    }


    public function testIsBackendWillReturnFalseIfRequestIsNotBackend(): void
    {
        $this->requestStack->expects($this->once())->method('getCurrentRequest')->willReturn($this->request);

        $this->scopeMatcher
            ->expects($this->once())
            ->method('isBackendRequest')
            ->with($this->request)
            ->willReturn(false);

        $this->scopeMatcher
            ->expects($this->never())
            ->method('isFrontendRequest');

        $this->assertFalse($this->helper->isBackend());
    }


    public function testIsFrontendWillReturnTrueIfRequestIsNull(): void
    {
        $this->requestStack->expects($this->once())->method('getCurrentRequest')->willReturn(null);

        $this->scopeMatcher
            ->expects($this->never())
            ->method('isBackendRequest');

        $this->scopeMatcher
            ->expects($this->never())
            ->method('isFrontendRequest');

        $this->assertFalse($this->helper->isFrontend());
    }


    public function testIsFrontendWillReturnTrueIfRequestIsFrontend(): void
    {
        $this->requestStack->expects($this->once())->method('getCurrentRequest')->willReturn($this->request);

        $this->scopeMatcher
            ->expects($this->once())
            ->method('isFrontendRequest')
            ->with($this->request)
            ->willReturn(true);

        $this->scopeMatcher
            ->expects($this->never())
            ->method('isBackendRequest');

        $this->assertTrue($this->helper->isFrontend());
    }


    public function testIsFrontendWillReturnFalseIfRequestIsNotFrontend(): void
    {
        $this->requestStack->expects($this->once())->method('getCurrentRequest')->willReturn($this->request);

        $this->scopeMatcher
            ->expects($this->once())
            ->method('isFrontendRequest')
            ->with($this->request)
            ->willReturn(false);

        $this->scopeMatcher
            ->expects($this->never())
            ->method('isBackendRequest');

        $this->assertFalse($this->helper->isFrontend());
    }
}
