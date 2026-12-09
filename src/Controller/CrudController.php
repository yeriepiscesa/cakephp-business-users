<?php
declare(strict_types=1);

namespace BusinessUsers\Controller;

use Cake\Core\Configure;
use Cake\Event\EventInterface;
use Cake\View\JsonView;
use Cake\View\XmlView;
use CrudConnect\Controller\ApiCrudController;

class CrudController extends ApiCrudController
{
    /**
     * @inheritDoc
     */
    public function initialize(): void
    {
        if (!$this->usesApiExtension()) {
            $this->crudConfigs['listeners'] = [];
        } else {
            $this->viewBuilder()->setClassName(
                $this->getRequest()->getParam('_ext') === 'json' ? JsonView::class : XmlView::class,
            );
        }

        parent::initialize();
    }

    /**
     * @inheritDoc
     */
    public function viewClasses(): array
    {
        return $this->usesApiExtension() ? parent::viewClasses() : [];
    }

    /**
     * @inheritDoc
     */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $theme = (string)Configure::read('BusinessUsers.theme', 'Uikit');
        $this->viewBuilder()->setTheme($theme);

        $prefix = $this->request->getParam('prefix');
        $action = $this->request->getParam('action');
        if ($prefix === 'Admin') {
            $layout = $action === 'lookup' ? 'ajax' : $theme . '.admin';
            $this->viewBuilder()->setLayout($layout);
        }
    }

    /**
     * Keep the admin forms and lookup templates for URLs without an API suffix.
     *
     * @return bool
     */
    private function usesApiExtension(): bool
    {
        return in_array($this->getRequest()->getParam('_ext'), ['json', 'xml'], true);
    }
}
