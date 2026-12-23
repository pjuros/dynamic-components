<?php

declare(strict_types=1);

namespace Pjuros\DynamicComponents\DynamicForm;

enum FieldType
{
    case STRING;
    case CURRENCY;
    case SELECT;
    case TEXT;
    case DATE;
    case PASSWORD;
    case CHECKBOX;
    case MULTISELECT;
}
