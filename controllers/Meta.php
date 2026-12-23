<?php declare(strict_types=1);

namespace RatMD\BlogHub\Controllers;

use BackendMenu;
use Backend\Classes\Controller;

class Meta extends Controller
{
    /**
     * Implemented Interfaces
     * @var array
     */
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class
    ];

    /**
     * Form Configuration File
     * @var string
     */
    public $formConfig = 'config_form.yaml';

    /**
     * List Configuration File
     * @var string
     */
    public $listConfig = 'config_list.yaml';

    /**
     * Set the backend menu context for post metadata.
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('RatMD.BlogHub', 'bloghub', 'meta');
    }
}
