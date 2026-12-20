<?php

function getcapShape()
{
    return [
        'b' => 'bell',
        'c' => 'conical',
        'x' => 'convex',
        'f' => 'flat',
        's' => 'sunken',
        'p' => 'spherical',
        'o' => 'others',
        'd' => 'depressed',
        '?' => 'indeterminate',
        'e' => 'elongated',
        'r' => 'branching'

    ];
}
function getcapSurface()
{
    return [
        'f' => 'none',
        'i' => 'fibrous',
        'g' => 'grooves',
        'y' => 'scaly',
        's' => "smooth",
        'd' => 'dry',
        'h' => "shiny",
        'l' => "leathery",
        'k' => 'silky',
        't' => 'sticky',
        'w' => 'wrinkled',
        'e' => 'fleshy',
        '?' => 'indeterminate'
    ];
}

function getAvailableColors()
{
    return [
        'n' => 'brown',
        'b' => 'buff',
        "g" => 'gray',
        'r' => 'green',
        'p' => 'pink',
        'u' => 'purple',
        'e' => 'red',
        'w' => 'white',
        'y' => 'yellow',
        'l' => 'blue',
        'o' => 'orange',
        'k' => 'black',
        'f' => 'none',
        '?' => 'indeterminate'
    ];
}
function getgillAttachment()
{
    return [
        'a' => 'adnate',
        'x' => 'adnexed',
        'd' => 'decurrent',
        'e' => 'free',
        's' => 'sinuate',
        'p' => 'pores',
        'f' => 'none',
        '?' => 'unknown'
    ];
}
function getgillSpacing()
{
    return [
        'c' => 'close',
        'd' => 'distant',
        '?' => 'indeterminate',
        'f' => 'No gills'
    ];
}
function getstemRoot()
{
    return [
        'b' => 'bulbous',
        's' => 'swollen',
        'c' => 'club',
        'u' => 'cup',
        'e' => 'equal',
        'z' => 'rhizomorphs',
        'r' => 'rooted',
        '?' => 'indeterminate',
        'f' => 'indeterminate'
    ];
}
function getringType()
{
    return [
        'c' => 'cobwebby',
        'e' => 'evanescent',
        'r' => 'flaring',
        'g' => 'grooved',
        'l' => 'large',
        'p' => 'pendant',
        's' => 'sheathing',
        'z' => 'zone',
        'y' => 'scaly',
        'm' => 'movable',
        'n' => 'none',
        '?' => 'unknown',
        'f' => 'indeterminate'
    ];
}
function getveilType()
{
    return [
        'u' => 'universal',
        'p' => 'partial',
        '?' => 'indeterminate'
    ];
}
function gethabitats()
{
    return [
        'g' => 'grasses',
        'l' => 'leaves',
        'm' => 'meadows',
        'p' => 'paths',
        'h' => 'heaths',
        'u' => 'urban',
        'w' => 'waste',
        'd' => 'woods',
        '?' => 'indeterminate'
    ];
}
function getSeasons()
{
    return [
        's' => 'spring',
        'u' => 'summer',
        'a' => 'autumn',
        'w' => 'winter'
    ];

}
function getEdibility(){
    return [
        'e'=>'edible',
        'p'=>'poisonous',
        'i'=>'inedible'
    ];
}