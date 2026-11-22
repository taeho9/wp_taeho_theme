<?php
/**
 * Taeho Blog Operator Profile Widget & Shortcode
 *
 * @package taehos-light-core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * [taeho_profile] 쇼트코드 등록
 * 사이드바 또는 본문 어디서나 [taeho_profile] 입력 시 세련된 프로필 카드를 출력합니다.
 */
function taeho_profile_card_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'title'       => '',
            'profile_url' => home_url( '/taeho-profile/' ),
            'btn_text'    => __( '프로필 보기', 'taehos-light-core' ),
        ),
        $atts,
        'taeho_profile'
    );

    // 기본 관리자 또는 현재 작성자 정보 가져오기
    $admin_user = get_user_by( 'email', get_option( 'admin_email' ) );
    $user_id    = $admin_user ? $admin_user->ID : 1;
    $user_name  = get_the_author_meta( 'display_name', $user_id ) ?: 'taeho';
    $user_desc  = get_the_author_meta( 'description', $user_id );
    if ( empty( $user_desc ) ) {
        $user_desc = esc_html__( 'IT 인프라, 정보보안 및 일상의 유익한 정보를 기록하는 블로그입니다.', 'taehos-light-core' );
    }

    ob_start();
    ?>
    <div class="sidebar-profile-card">
        <?php if ( ! empty( $atts['title'] ) ) : ?>
            <h2 class="widget-title"><?php echo esc_html( $atts['title'] ); ?></h2>
        <?php endif; ?>
        <div class="sidebar-profile-avatar">
            <a href="<?php echo esc_url( $atts['profile_url'] ); ?>" title="<?php echo esc_attr( $user_name ); ?> 프로필 보기">
                <?php echo get_avatar( $user_id, 90, '', esc_attr( $user_name ) ); ?>
            </a>
        </div>
        <div class="sidebar-profile-info">
            <h3 class="sidebar-profile-name">
                <a href="<?php echo esc_url( $atts['profile_url'] ); ?>"><?php echo esc_html( $user_name ); ?></a>
            </h3>
            <span class="author-badge"><?php esc_html_e( '블로그 운영자', 'taehos-light-core' ); ?></span>
            <div class="sidebar-profile-desc">
                <?php echo wp_kses_post( $user_desc ); ?>
            </div>
            <div class="sidebar-profile-action">
                <a href="<?php echo esc_url( $atts['profile_url'] ); ?>" class="author-profile-btn">
                    <?php echo esc_html( $atts['btn_text'] ); ?>
                </a>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'taeho_profile', 'taeho_profile_card_shortcode' );

/**
 * Taeho 운영자 프로필 커스텀 위젯 클래스
 */
class Taeho_Profile_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'taeho_profile_widget',
            __( '★ 블로그 운영자 프로필 (Taeho)', 'taehos-light-core' ),
            array(
                'description' => __( '사이드바에 아바타, 운영자 소개, 프로필 보기 링크가 포함된 카드를 표시합니다.', 'taehos-light-core' ),
                'classname'   => 'widget_taeho_profile',
            )
        );
    }

    public function widget( $args, $instance ) {
        $title       = ! empty( $instance['title'] ) ? $instance['title'] : '';
        $profile_url = ! empty( $instance['profile_url'] ) ? $instance['profile_url'] : home_url( '/taeho-profile/' );
        $btn_text    = ! empty( $instance['btn_text'] ) ? $instance['btn_text'] : __( '프로필 보기', 'taehos-light-core' );
        $custom_desc = ! empty( $instance['custom_desc'] ) ? $instance['custom_desc'] : '';

        // 관리자 정보 가져오기
        $admin_user = get_user_by( 'email', get_option( 'admin_email' ) );
        $user_id    = $admin_user ? $admin_user->ID : 1;
        $user_name  = get_the_author_meta( 'display_name', $user_id ) ?: 'taeho';

        // 소개글 결정 (위젯 개별 설정 우선, 없으면 워드프레스 사용자 프로필 바이오그래피 연동)
        if ( ! empty( $custom_desc ) ) {
            $user_desc = $custom_desc;
        } else {
            $user_desc = get_the_author_meta( 'description', $user_id );
            if ( empty( $user_desc ) ) {
                $user_desc = esc_html__( 'IT 인프라, 정보보안 및 일상의 유익한 정보를 기록하는 블로그입니다.', 'taehos-light-core' );
            }
        }

        echo $args['before_widget'];

        if ( ! empty( $title ) ) {
            echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
        }
        ?>
        <div class="sidebar-profile-card">
            <div class="sidebar-profile-avatar">
                <a href="<?php echo esc_url( $profile_url ); ?>" title="<?php echo esc_attr( $user_name ); ?> 프로필 보기">
                    <?php echo get_avatar( $user_id, 90, '', esc_attr( $user_name ) ); ?>
                </a>
            </div>
            <div class="sidebar-profile-info">
                <h3 class="sidebar-profile-name">
                    <a href="<?php echo esc_url( $profile_url ); ?>"><?php echo esc_html( $user_name ); ?></a>
                </h3>
                <span class="author-badge"><?php esc_html_e( '블로그 운영자', 'taehos-light-core' ); ?></span>
                <div class="sidebar-profile-desc">
                    <?php echo wp_kses_post( $user_desc ); ?>
                </div>
                <div class="sidebar-profile-action">
                    <a href="<?php echo esc_url( $profile_url ); ?>" class="author-profile-btn">
                        <?php echo esc_html( $btn_text ); ?>
                    </a>
                </div>
            </div>
        </div>
        <?php
        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title       = ! empty( $instance['title'] ) ? $instance['title'] : __( '프로필', 'taehos-light-core' );
        $profile_url = ! empty( $instance['profile_url'] ) ? $instance['profile_url'] : home_url( '/taeho-profile/' );
        $btn_text    = ! empty( $instance['btn_text'] ) ? $instance['btn_text'] : __( '프로필 보기', 'taehos-light-core' );
        $custom_desc = ! empty( $instance['custom_desc'] ) ? $instance['custom_desc'] : '';
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( '위젯 제목 (생략 가능):', 'taehos-light-core' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'profile_url' ) ); ?>"><?php esc_html_e( '프로필 페이지 URL:', 'taehos-light-core' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'profile_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'profile_url' ) ); ?>" type="url" value="<?php echo esc_attr( $profile_url ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'btn_text' ) ); ?>"><?php esc_html_e( '버튼 문구:', 'taehos-light-core' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'btn_text' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'btn_text' ) ); ?>" type="text" value="<?php echo esc_attr( $btn_text ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'custom_desc' ) ); ?>"><?php esc_html_e( '개별 소개글 (비워두면 사용자 프로필 연동):', 'taehos-light-core' ); ?></label>
            <textarea class="widefat" rows="3" id="<?php echo esc_attr( $this->get_field_id( 'custom_desc' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'custom_desc' ) ); ?>"><?php echo esc_textarea( $custom_desc ); ?></textarea>
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        $instance                = array();
        $instance['title']       = ! empty( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['profile_url'] = ! empty( $new_instance['profile_url'] ) ? esc_url_raw( $new_instance['profile_url'] ) : home_url( '/taeho-profile/' );
        $instance['btn_text']    = ! empty( $new_instance['btn_text'] ) ? sanitize_text_field( $new_instance['btn_text'] ) : __( '프로필 보기', 'taehos-light-core' );
        $instance['custom_desc'] = ! empty( $new_instance['custom_desc'] ) ? wp_kses_post( $new_instance['custom_desc'] ) : '';
        return $instance;
    }
}

// 위젯 등록
function taeho_register_profile_widget() {
    register_widget( 'Taeho_Profile_Widget' );
}
add_action( 'widgets_init', 'taeho_register_profile_widget' );
