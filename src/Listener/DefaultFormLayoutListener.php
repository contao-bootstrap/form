<?php

declare(strict_types=1);

namespace ContaoBootstrap\Form\Listener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\CoreBundle\Event\LayoutEvent;
use Contao\LayoutModel;
use Contao\PageModel;
use Netzmacht\Contao\FormDesigner\Listener\AbstractListener;

final class DefaultFormLayoutListener extends AbstractListener
{
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    #[AsHook('getPageLayout')]
    public function onGetPageLayout(PageModel $pageModel, LayoutModel $layoutModel): void
    {
        $this->registerDefaultLayout();
    }

    /**
     * Register the default form layout for modern layouts.
     *
     * Modern layouts are rendered by the content composition builder which does not trigger the getPageLayout hook.
     * The layout event is dispatched before the slots are rendered, so the default layout is registered in time.
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function onLayout(LayoutEvent $event): void
    {
        $this->registerDefaultLayout();
    }

    private function registerDefaultLayout(): void
    {
        if ($this->manager->hasDefaultThemeLayout()) {
            return;
        }

        $this->manager->setDefaultThemeLayout($this->factory->create('bs_default', []));
    }
}
