<?php
namespace My\Component\Example\Site\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

class AjaxController extends BaseController
{
    public function mapsearch(): void
    {
        try {
            $this->checkToken('get');
        
            $north = $this->input->get('north', 0, 'FLOAT');
            $south = $this->input->get('south', 0, 'FLOAT');
            $east = $this->input->get('east', 0, 'FLOAT');
            $west = $this->input->get('west', 0, 'FLOAT');

            $model = $this->getModel('landmark');
            $results = $model->getSearchResults($north, $south, $east, $west);

            echo new JsonResponse($results);

        } catch (\Exception $e) {
            echo new JsonResponse($e);
        }

        $this->app->close();
    }
}