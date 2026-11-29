<?php

class DRA_Admin {

	/**
	 * Loop through all routes returned by the REST API and display them on-screen
	 *
	 * @param string $role
	 */
	static function display_route_checkboxes( $role = 'none' ) {
		$grouped        = DRA_Helpers::get_rest_routes_grouped_by_namespace();
		$allowed_routes = DRA_Helpers::get_allowed_routes( $role );

		$loop_counter = 0;
		$is_first     = true;

		foreach ( $grouped as $namespace_route => $routes ) {
			if ( empty( $routes ) && '/' !== $namespace_route ) {
				continue;
			}

			if ( ! $is_first ) {
				echo '</ul>';
			}
			$is_first = false;

			$checked_prop      = self::get_route_checked_prop( $namespace_route, $allowed_routes );
			$is_root           = ( '/' === $namespace_route );
			$route_for_display = $is_root
				? '/ <em>' . esc_html__( 'REST API ROOT', 'disable-json-api' ) . '</em>'
				: esc_html( $namespace_route );

			$namespace_is_routable = in_array( $namespace_route, $routes, true ) || $is_root;

			if ( $namespace_is_routable ) {
				printf(
					"<label class='switch'><input name='rest_routes[]' value='%s' type='checkbox' id='dra_namespace_%d' onclick='dra_namespace_click(\"%s\", %d)' %s><span class='slider'></span></label><h2><label for='dra_namespace_%d'>&nbsp;%s</label></h2><ul>",
					esc_attr( $namespace_route ),
					$loop_counter,
					esc_js( $namespace_route ),
					$loop_counter,
					$checked_prop,
					$loop_counter,
					$route_for_display
				);

				if ( $is_root ) {
					echo '<li>' . sprintf(
						/* translators: %s: REST API root URL */
						esc_html__( 'On this website, the REST API root is %s', 'disable-json-api' ),
						'<strong>' . esc_url( rest_url() ) . '</strong>'
					) . '</li>';
				}

				$loop_counter++;
			} else {
				echo '<h2>' . esc_html( $namespace_route ) . '</h2><ul>';
			}

			foreach ( $routes as $route ) {
				if ( $route === $namespace_route ) {
					continue;
				}

				$checked_prop = self::get_route_checked_prop( $route, $allowed_routes );
				printf(
					"<li><label class='switch'><input name='rest_routes[]' id='dra_namespace_%d' value='%s' type='checkbox' data-namespace='%s' %s><span class='slider'></span></label><label for='dra_namespace_%d'>&nbsp;%s</label></li>",
					$loop_counter,
					esc_attr( $route ),
					esc_attr( $namespace_route ),
					$checked_prop,
					$loop_counter,
					esc_html( $route )
				);
				$loop_counter++;
			}
		}

		if ( ! $is_first ) {
			echo '</ul>';
		}
	}


	static function get_route_checked_prop( $route, $allowed_routes ) {
		$is_route_checked = in_array( esc_html( $route ), array_map( 'esc_html', $allowed_routes ), true );

		return checked( $is_route_checked, true, false );
	}


	/**
	 * Displays setting for default role on admin page
	 *
	 * @param $role
	 */
	static function display_role_default_allow( $role ) {
		$default_allow_true_checked  = '';
		$default_allow_false_checked = '';

		$role_default_allow = DRA_Helpers::get_default_allow_for_role( $role );
		if ( $role_default_allow ) {
			$default_allow_true_checked = ' checked="checked"';
		} else {
			$default_allow_false_checked = ' checked="checked"';
		}

		/* translators: name of user role */
		echo sprintf( '<h2>%s</h2>', sprintf( esc_html__( 'Manage Rules for %s Users', 'disable-json-api' ), DRA_Helpers::get_role_name( $role ) ) );
		?>
        <p style="font-style:italic;">
			<?php
			echo esc_html__( 'NOTE: New routes may be added in the future by plugins, themes, or WordPress itself.', 'disable-json-api' );
			echo '<br />';
			echo esc_html__( 'If you choose to manage access for a user role, you will have to come back and add permissions for any new routes later.', 'disable-json-api' );
			?>
        </p>
        <label><input type="radio" name="default_allow" value="0" <?php echo $default_allow_false_checked; ?>>&nbsp;<?php echo esc_html__( 'Manage REST API Access', 'disable-json-api' ); ?></label>
        &nbsp;&nbsp;&nbsp;
        <label><input type="radio" name="default_allow" value="1" <?php echo $default_allow_true_checked; ?>>&nbsp;<?php echo esc_html__( 'Allow Full REST API Access', 'disable-json-api' ); ?></label>
		<?php
	}


}
