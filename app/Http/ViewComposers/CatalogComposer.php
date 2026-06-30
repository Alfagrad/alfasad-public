<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;

class CatalogComposer
{
    public function compose(View $view)
    {

        $opt_style = $purcent_style = $mr_style = 'flex';
        $button_opt_class = $button_purcent_class = $button_mr_class = "active";
        $item_line_opt_style = $item_line_purcent_style = $item_line_mr_style = 'flex';

        if (isset($_COOKIE['opt_state']) && !$_COOKIE['opt_state']) {
            $opt_style = 'none';
            $button_opt_class = "";
            $item_line_opt_style = 'none';
        }

        if (isset($_COOKIE['purcent_state']) && !$_COOKIE['purcent_state']) {
            $purcent_style = 'none';
            $button_purcent_class = "";
            $item_line_purcent_style = 'none';
        }

        if (isset($_COOKIE['mr_state']) && !$_COOKIE['mr_state']) {
            $mr_style = 'none';
            $button_mr_class = "";
            $item_line_mr_style = 'none';
        }

        return $view->with(
            compact(
                'opt_style',
                'button_opt_class',
                'item_line_opt_style',
                'purcent_style',
                'button_purcent_class',
                'item_line_purcent_style',
                'mr_style',
                'button_mr_class',
                'item_line_mr_style'
            )
        );
    }
}
