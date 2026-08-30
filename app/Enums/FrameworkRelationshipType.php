<?php

namespace App\Enums;

enum FrameworkRelationshipType: string
{
    case RecommendedNext = 'recommended_next';
    case Prerequisite = 'prerequisite';
    case Complementary = 'complementary';
    case ConvertsTo = 'converts_to';
    case ProvidesInputTo = 'provides_input_to';
}
