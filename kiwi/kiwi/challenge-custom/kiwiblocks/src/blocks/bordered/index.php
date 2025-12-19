<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bordered Grid Block
 */
class Kiwiblocks_Bordered extends Kiwiblocks_Block{

    /**
     * Constructor
     */
    function __construct(){

        $this->name = 'bordered';
        $this->slug = 'kiwiblocks/bordered';

        $this->attributes = array(
            'uid' => array(
                'type' => 'string',
                'default' => ''
            ),
            'isAuthorVisible' => array(
                'type' => 'boolean',
                'default' => true
            ),
            'isDateVisible' => array(
                'type' => 'boolean',
                'default' => true
            ),
            'areCategoriesVisible' => array(
                'type' => 'boolean',
                'default' => true
            ),
            'categoriesSelected' => array(
                'type' => 'array',
                'default' => array(),
                'items'   => [
                    'type' => 'object',
                ]
            ),
            'postsNumber' => array(
                'type' => 'number',
                'default' => 6
            ),
            'columns' => array(
                'type' => 'number',
                'default' => 3
            ),
            'tabletColumns' => array(
                'type' => 'number',
                'default' => 2
            ),
            'mobileColumns' => array(
                'type' => 'number',
                'default' => 1
            ),
            'fontSize' => array(
                'type' => 'number',
                'default' => 16
            ),
            'tabletFontSize' => array(
                'type' => 'number',
                'default' => 16
            ),
            'mobileFontSize' => array(
                'type' => 'number',
                'default' => 16
            ),
            'titleColor' => array(
                'type' => 'string',
                'default' => '#5e35b1'
            ),
            'categoryColor' => array(
                'type' => 'string',
                'default' => '#e53935'
            ),
            'excerptColor' => array(
                'type' => 'string',
                'default' => '#555555'
            ),
            'readmoreColor' => array(
                'type' => 'string',
                'default' => '#ffffff'
            ),
            'readmoreBGColor' => array(
                'type' => 'string',
                'default' => '#d32f2f'
            ),
            'authorColor' => array(
                'type' => 'string',
                'default' => '#777777'
            ),
            'dateColor' => array(
                'type' => 'string',
                'default' => '#777777'
            ),
            'borderColor' => array(
                'type' => 'string',
                'default' => '#f1f1f1'
            ),
            'hasBorderedImage' => array(
                'type' => 'boolean',
                'default' => false,
            ),
            'marginTop' => array(
                'type' => 'number',
                'default' => 0
            ),
            'marginBottom' => array(
                'type' => 'number',
                'default' => 20
            ),
            'paddingTop' => array(
                'type' => 'number',
                'default' => 20
            ),
            'paddingBottom' => array(
                'type' => 'number',
                'default' => 20
            ),
            'paddingLeft' => array(
                'type' => 'number',
                'default' => 0
            ),
            'paddingRight' => array(
                'type' => 'number',
                'default' => 0
            ),
            'backgroundColor' => array(
                'type' => 'string',
                'default' => 'rgba(0,0,0,0)'
            ),
            'isExcerptVisible' => array(
                'type' => 'boolean',
                'default' => true,
            ),
            'isPaginationEnabled' => array(
                'type' => 'boolean',
                'default' => false,
            ),
            'paginationMaxPages' => array(
                'type' => 'number',
                'default' => 3,
            ),
            'paginationPos' => array(
                'type' => 'string',
                'default' => 'top',
            ),
            'paginationColor' => array(
                'type' => 'string',
                'default' => '#333333',
            ),
            'paginationBgColor' => array(
                'type' => 'string',
                'default' => '#e9e9e9',
            ),
            'paginationActiveColor' => array(
                'type' => 'string',
                'default' => '#ffffff',
            ),
            'paginationActiveBgColor' => array(
                'type' => 'string',
                'default' => '#d32f2f',
            ),
            'isReadMoreVisible' => array(
                'type' => 'boolean',
                'default' => true
            ),
            'readMoreText' => array(
                'type' => 'string',
                'default' => __('Read More', 'kiwiblocks')
            ),
            'postsOrder' => array(
                'type' => 'string',
                'default' => 'date'
            ),
        );

        add_action( 'init', array( $this, 'init' ) );
        add_action( 'wp_ajax_kiwiblocks_' . $this->name, array( $this, 'ajaxRender' ));
        add_action( 'wp_ajax_nopriv_kiwiblocks_' . $this->name, array( $this, 'ajaxRender' ));
    }

    /**
     * Render Style
     */
    protected function renderStyle( $attributes ){

        extract( $attributes );
    
        return "
            #{$uid}.kiwiblocks--bordered{
                font-size: {$mobileFontSize}px;
                padding: {$paddingTop}px {$paddingRight}px {$paddingBottom}px {$paddingLeft}px;
                margin-top: {$marginTop}px;
                margin-bottom: {$marginBottom}px;
                background-color: {$backgroundColor};
            }

            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__content{
                border-color: {$borderColor};
            }

            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__title a,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__title a:hover,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__title a:focus,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__title a:visited{
                color: {$titleColor};
            }
    
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__meta{
                color: {$dateColor};
            }
    
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__meta .kiwiblocks__entry__author,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__meta .kiwiblocks__entry__author:hover,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__meta .kiwiblocks__entry__author:focus,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__meta .kiwiblocks__entry__author:visited{
                color: {$authorColor};
            }

            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__categories a,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__categories a:hover,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__categories a:focus,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__categories a:visited{
                color: $categoryColor;
            }
    
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__excerpt{
                color: $excerptColor;
            }
    
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__readmore,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__readmore:hover,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__readmore:focus,
            #{$uid}.kiwiblocks--bordered .kiwiblocks__entry__readmore:visited{
                color: $readmoreColor;
                background-color: $readmoreBGColor;
            }   

            #{$uid}.kiwiblocks--bordered .kiwiblocks__pagination span{
                color: {$paginationColor};
                background-color: {$paginationBgColor};
            }
    
            #{$uid}.kiwiblocks--bordered .kiwiblocks__pagination span.__active{
                color: {$paginationActiveColor};
                background-color: {$paginationActiveBgColor};
            }

            @media all and (min-width: 768px) {
                #{$uid}.kiwiblocks--bordered{
                    font-size: {$tabletFontSize}px;
                }
            }
    
            @media all and (min-width: 992px) {
                #{$uid}.kiwiblocks--bordered{
                    font-size: {$fontSize}px;
                }
            }

        ";
    
    }

}

new Kiwiblocks_Bordered;
