<?php
namespace My\Component\Example\Site\View\Landmark;
 
\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

class HtmlView extends BaseHtmlView 
{
    function display($tpl = null)
    {
        $this->data = $this->getModel()->getItem();
        
        // Handle access
        $app = Factory::getApplication();
        $user = $app->getIdentity();
        $levels = $user->getAuthorisedViewLevels();
        $canView = \in_array($this->data->access, $levels);
        if (!$canView) {
            if ($user->guest) {  // redirect to login page
                $return = \base64_encode(Uri::getInstance());
                $login_url_with_return = Route::_('index.php?option=com_users&view=login&return=' . $return);
                $app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'notice');
                $app->redirect($login_url_with_return);
            } else {            // just return status 403
                $app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
                $app->setHeader('status', 403, true);
            }
            return;
        }
        
        parent::display($tpl);

        $document = $this->getDocument();
        $document->setTitle($this->data->title);
    }
}