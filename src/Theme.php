<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme;

final class Theme
{
    public const string ID = 'summit';

    public const string NAME = 'Summit';

    public const string PACKAGE = 'atendwa/filament-theme-summit';

    public const string DESCRIPTION = 'One night-blue panel of figures over white cards';

    public const string SWATCH = 'linear-gradient(#262a6b, #262a6b) no-repeat 3px 4px / 20px 5px, #f6f6fd';

    public const float HUE = 284;

    public const float STRENGTH = .2;

    /**
     * Whether the login page has the picture of the error pages behind it. One that stands beside the form is only for errors.
     */
    public const bool PICTURE_ON_LOGIN = false;
}
