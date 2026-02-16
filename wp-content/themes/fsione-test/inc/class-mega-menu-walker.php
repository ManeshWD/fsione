<?php
/**
 * Custom Walker for Mega Menu.
 *
 * Appends the featured image of the page to the dropdown menu.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Software_Company_Mega_Menu_Walker extends Walker_Nav_Menu {

	/**
	 * Starts the list before the elements are added.
	 *
	 * @param string $output Used to append additional content (passed by reference).
	 * @param int    $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args An object of wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent = str_repeat( $t, $depth );
		
        // Main Mega Menu Container
		if ( 0 === $depth ) {
            // Simple dropdown container
			$output .= "{$n}{$indent}<ul class=\"mega-menu-dropdown\">{$n}";
            
            // Add parent's featured image as banner at the top
            $parent = $this->current_item; 
            
            if ( $parent ) {
                $post_id = url_to_postid( $parent->url );
                if ( $post_id && has_post_thumbnail( $post_id ) ) {
                     $img = get_the_post_thumbnail_url( $post_id, 'medium_large' );
                     // Create a special list item for the featured image banner
                     $output .= '<li class="mega-menu-featured-item">';
                     $output .= '<a href="' . esc_url( $parent->url ) . '">';
                     $output .= '<div class="menu-item-image"><img src="' . esc_url( $img ) . '" alt=""></div>';
                     $output .= '</a>';
                     $output .= '</li>';
                }
            }
            
            // Child items will be added here by WordPress
            
		} else {
             // Normal sub-sub menu
             $output .= "{$n}{$indent}<ul class=\"sub-menu\">{$n}";
        }
	}

    // Property to track parent
    public $current_item;

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        // Track current item for start_lvl usage if it has children
        if ( $args->walker->has_children && 0 === $depth ) {
            $this->current_item = $item;
        }

		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		if ( $args->walker->has_children ) {
			$classes[] = 'menu-item-has-children';
		}

		$args = apply_filters( 'nav_menu_item_args', $args, $item, $depth );

		$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id = apply_filters( 'nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args, $depth );
		$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

		$output .= $indent . '<li' . $id . $class_names .'>';

		$atts = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target )     ? $item->target     : '';
		$atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';
		$atts['href']   = ! empty( $item->url )        ? $item->url        : '';

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		// Retrieve Featured Image using Thumbnail
		$image_html = '';
		if ( $depth > 0 ) { // Child items in the Right Panel
            
            // 1. Check for Custom SVG Icon
            $svg_url = get_post_meta( $item->ID, '_menu_item_svg_url', true );
            
            if ( ! empty( $svg_url ) ) {
                // Use SVG
                $image_html = '<div class="menu-item-image"><img src="' . esc_url( $svg_url ) . '" alt="' . esc_attr( $title ) . '" class="svg-icon"></div>';
            } else {
                // 2. Fallback to Page Featured Image
                $post_id = url_to_postid( $item->url );
                if ( $post_id && has_post_thumbnail( $post_id ) ) {
                    $image_url = get_the_post_thumbnail_url( $post_id, 'thumbnail' ); // Small icon size
                    $image_html = '<div class="menu-item-image"><img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $title ) . '"></div>';
                }
            }

            // 3. Fallback to Default Icon if neither exists
            if ( empty( $image_html ) ) {
                 // Clean fallback
                 $image_html = '<div class="menu-item-image icon-fallback"><span class="icon">📄</span></div>';
            }
		}

		$item_output = $args->before;
		$item_output .= '<a' . $attributes . '>';
		
		// Structure for Mega Menu Item (Image + Text)
		if ( ! empty( $image_html ) ) {
			$item_output .= $image_html;
            $item_output .= '<div class="menu-item-text">';
			$item_output .= $args->link_before . '<span class="menu-title">' . $title . '</span>' . $args->link_after;
			if ( ! empty( $item->description ) ) {
				$item_output .= '<span class="menu-description">' . esc_html( $item->description ) . '</span>';
			}
			$item_output .= '</div>';
		} else {
			// Normal Link (Top Level)
            $item_output .= $args->link_before . $title . $args->link_after;
		}

		// Dropdown indicator for top level
		if ( $args->walker->has_children && 0 === $depth ) {
             $item_output .= ' <span class="dropdown-icon"></span>';
		}

		$item_output .= '</a>';
		$item_output .= $args->after;

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
    
    // Close the custom containers in end_lvl
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent = str_repeat( $t, $depth );
        
        if ( 0 === $depth ) {
            $output .= "</ul>{$n}"; // Close mega-menu-dropdown ul
        } else {
            $output .= "$indent</ul>{$n}";
        }
	}
}
