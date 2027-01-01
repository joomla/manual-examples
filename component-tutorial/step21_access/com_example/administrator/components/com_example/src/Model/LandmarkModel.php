<?php
namespace My\Component\Example\Administrator\Model;
 
\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;

class LandmarkModel extends AdminModel
{
    function getForm($data = array(), $loadData = true)
    {
        $form = $this->loadForm(
            'com_example.landmark', // a name you assign to the form - include com_example to make it unique
            'landmark',             // the xml filename - Joomla will find it in forms/landmark.xml
            array(
                'control' => 'jform',       // the name of the parameter in the HTTP POST
                'load_data' => $loadData    // whether to prefill data or not
            )
        );

        if (empty($form))
        {
            return false;
        }

        return $form;
    }
    
    protected function loadFormData()  // the callback function which is called if $loadData was true
    {
        $app = Factory::getApplication();
        
        // Check the session for previously entered form data.
        $data = $app->getUserState('com_example.edit.landmark.data', array());

        if (empty($data))
        {
            $data = $this->getItem();
        }
        
        $id = $app->getInput()->get('id', 0, 'INT');
        if ($id === 0) {
            // new record - set the default access level to whatever is set in global config
            $data->access = $app->get('access');
        }

        return $data;
    }
    
    // function to get the allowable reference organisations from component config
    // returned as a string
    public function getReferenceOrganisations()
    {
        $params = ComponentHelper::getParams('com_example');
        $refOrgs = $params->get('referenceOrganisations');
        return $refOrgs;
    }
    
    protected function preprocessForm(Form $form, $data, $group = 'content')
    {
        $refOrgs = $this->getReferenceOrganisations();
        $error_message = sprintf(Text::_('COM_EXAMPLE_INVALID_REFERENCE'), $refOrgs);
        $form->setFieldAttribute("reference", "data-validation-text", $error_message);
        
        parent::preprocessForm($form, $data, $group);
    }
}