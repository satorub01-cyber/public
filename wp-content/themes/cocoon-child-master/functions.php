<?php //子テーマ用関数
if ( !defined( 'ABSPATH' ) ) exit;

//子テーマ用のビジュアルエディタースタイルを適用
add_editor_style();

//以下に子テーマ用の関数を書く
// ▼▼▼ コトダマンDB用 カスタム関数 ▼▼▼

/**
 * ターム（属性・種族）に設定されたアイコン画像を取得する関数
 * * @param object $term タームオブジェクト
 * @param string $class_name imgタグにつけるクラス名
 * @return string imgタグまたはターム名
 */
function get_term_icon_html($term, $class_name = 'term-icon') {
    if (!$term || !is_object($term)) return '未設定';

    // ACFでタームに紐付いた画像IDを取得
    // ※第2引数に "taxonomy_term_ID" 形式の文字列、またはタームオブジェクトを渡す
    $icon_id = get_field('term_icon', $term);

    if ($icon_id) {
        // 画像があればIMGタグを返す
        return wp_get_attachment_image($icon_id, 'full', false, ['class' => $class_name, 'alt' => $term->name]);
    } else {
        // 画像がなければ文字（名前）を返す
        return $term->name;
    }
}
/**
 * 所属グループのリストから、表示すべき「メインの1つ」の名前を返す関数
 * @param array|object $terms タクソノミーオブジェクトの配列
 * @return string グループ名
 */
function get_primary_affiliation_name($terms) {
    if (empty($terms)) return 'なし';
    if (!is_array($terms)) $terms = [$terms]; // 配列でなければ配列化

    // 1つだけならそれを返す
    if (count($terms) === 1) {
        return $terms[0]->name;
    }

    // 複数ある場合の優先順位リスト (Slug)
    $priority_slugs = [
        'omni_melody',          // 全の戦律
        'wish_of_three_kingdoms',
        'journey_to_dream',
        // ここに追加していけば全ページに反映される！
    ];

    $found_term = null;

    // 優先リストと照合
    foreach ($priority_slugs as $slug) {
        foreach ($terms as $term) {
            if ($term->slug === $slug) {
                $found_term = $term;
                break 2; 
            }
        }
    }

    // 子要素優先
    if (!$found_term) {
        foreach ($terms as $term) {
            if ($term->parent != 0) {
                $found_term = $term;
                break;
            }
        }
    }

    // 決まらなければ最初のもの
    if (!$found_term) {
        $found_term = $terms[0];
    }

    return $found_term->name;
}

/**
 * タクソノミーのリストを受け取り、名前を連結して文字列で返す汎用関数
 * * @param array|object|WP_Error $terms get_the_terms() や get_field() の戻り値
 * @param string $separator 区切り文字（デフォルトは '・'）
 * @param string $default データがない時の表示（デフォルトは '未入力'）
 * @return string 整形された文字列
 */
function get_terms_string($terms, $separator = '・', $default = '未入力') {
    // エラーチェックや空チェック
    if (empty($terms) || is_wp_error($terms)) {
        return $default;
    }

    // A. 配列の場合（複数選択）
    if (is_array($terms)) {
        // 名前だけを抜き出して連結
        $names = wp_list_pluck($terms, 'name');
        return implode($separator, $names);
    }
    
    // B. 単体オブジェクトの場合（単数選択）
    if (is_object($terms)) {
        return $terms->name;
    }

    // C.もとから文字列が来てた時
    return (string)$terms;

    return $default;
}