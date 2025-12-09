<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Session Name
    |--------------------------------------------------------------------------
    |
    | The name of the tmux session. Defaults to the project directory name.
    | You can override this with the TMUX_SESSION environment variable.
    |
    */

    'session_name' => env('TMUX_SESSION', basename(base_path())),

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | The tmux layout to use for arranging panes. Options include:
    | - tiled: Panes are spread evenly in both directions
    | - even-horizontal: Panes spread left to right
    | - even-vertical: Panes spread top to bottom
    | - main-horizontal: One large pane on top, others below
    | - main-vertical: One large pane on left, others on right
    |
    */

    'layout' => 'tiled',

    /*
    |--------------------------------------------------------------------------
    | Panes
    |--------------------------------------------------------------------------
    |
    | Define the panes that should be created in the tmux session.
    |
    | Each pane can have the following options:
    | - command: The command to run (null for empty shell)
    | - name: A friendly name for the pane (used in messages)
    | - optional: If true, can be skipped with --skip-{name} flag
    | - env: Array of environment variables to set before running
    |
    */

    'panes' => [
        [
            'name' => 'vite',
            'command' => 'npm run dev',
            'optional' => false,
        ],
        [
            'name' => 'queue',
            'command' => 'php artisan queue:listen',
            'optional' => true,
        ],
        [
            'name' => 'share',
            'command' => 'herd share',
            'optional' => true,
        ],
        [
            'name' => 'shell',
            'command' => null,
            'optional' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Auto-attach
    |--------------------------------------------------------------------------
    |
    | Whether to automatically attach to the tmux session after creating it.
    | If false, the session will be created in detached mode.
    |
    */

    'auto_attach' => true,

    /*
    |--------------------------------------------------------------------------
    | Select Pane
    |--------------------------------------------------------------------------
    |
    | The index (0-based) of the pane to select after setup, or the name
    | of the pane. Set to null to keep the default selection.
    |
    */

    'select_pane' => 'shell',

];
