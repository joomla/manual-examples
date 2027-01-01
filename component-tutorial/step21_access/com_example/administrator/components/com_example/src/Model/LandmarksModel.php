<?php

namespace My\Component\Example\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\MVC\Factory\MVCFactoryInterface;
use Joomla\Database\ParameterType;
use Joomla\CMS\Factory;

class LandmarksModel extends ListModel
{
    public function __construct($config = [], ?MVCFactoryInterface $factory = null)
    {
        if (empty($config['filter_fields'])) {
            $config['filter_fields'] = [
                'lm.id',
                'lm.title',
                'lm.published',
                'lm.access',
                'latitude',
                'reference',
            ];
        }
        parent::__construct($config, $factory);
    }
    
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true);

        $query->select('lm.id, lm.title, lm.published, lm.access, latitude, longitude, reference')
            ->from($db->quoteName('#__example_landmarks', 'lm'));

        // Filtering - by search string
        $search = $this->getState('filter.search');
        if (!empty($search)) {
            $search = '%' . str_replace(' ', '%', trim($search)) . '%';
            $query->where($db->quoteName('lm.title') . ' LIKE :search')
                  ->bind(':search', $search);
        }
        
        // Filtering - by published state
        $published = (string) $this->getState('filter.published');
        if ($published !== '*') {  // if All is selected, then we don't add a WHERE clause, otherwise ...
            if (is_numeric($published)) {  // if a single publish state is selected, then add WHERE clause for that state
                $state = (int) $published;
                $query->where($db->quoteName('lm.published') . ' = :state')
                    ->bind(':state', $state, ParameterType::INTEGER);
            } else {  // if no particular state is selected, then add WHERE clause to include Published and Unpublished states
                $query->whereIn($db->quoteName('lm.published'), [0,1]);
            }
        }
        // Access - limit the rows returned by what this user is permitted to view
        $user = Factory::getApplication()->getIdentity();
        $levels = $user->getAuthorisedViewLevels();
        $query->whereIn($db->quoteName('lm.access'), $levels);

        // Access - get the matching title of the access integer, via the #__viewlevels table (which we call v)
        $query->select($db->quoteName('v.title', 'access_level'));  // SELECT `v.title` AS `access_level`
        $query->join('LEFT', $db->quoteName('#__viewlevels', 'v'), $db->quoteName('v.id') . ' = ' . $db->quoteName('lm.access'));

        // Ordering
        $orderCol  = $this->state->get('list.ordering', 'lm.id');
        $orderDirn = $this->state->get('list.direction', 'ASC');
        $query->order($db->escape($orderCol) . ' ' . $db->escape($orderDirn));

        return $query;
    }
    
    protected function populateState($ordering = 'lm.id', $direction = 'asc')
    {
        parent::populateState($ordering, $direction);
    }
}