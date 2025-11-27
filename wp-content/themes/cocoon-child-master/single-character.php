<?php //通常ページとAMPページの切り分け

/**
 * Cocoon WordPress Theme
 * @author: yhira
 * @link: https://wp-cocoon.com/
 * @license: http://www.gnu.org/licenses/gpl-2.0.html GPL v2 or later
 */
if (!defined('ABSPATH')) exit;

if (!is_amp()) {
    get_header();
} else {
    cocoon_template_part('tmp/amp-header');
}
?>

<?php //投稿ページ内容
cocoon_template_part('tmp/single-contents'); ?>

<?php

//基本的なデータの呼び出し
$field_list = ['hp', 'atk', 'pre_evo_name', 'rarity'];
$taxonomy_list = ['attribute', 'species', 'affiliation', 'rarity', 'available_moji'];
$chara_data_field = [];
$chara_data_taxo = [];
foreach ($field_list as $field) {
    $chara_data_field[$field] = get_field($field);
}

foreach ($taxonomy_list as $taxonomy) {
    $chara_data_taxo[$taxonomy] = get_field($taxonomy);
}

$avai_moji_terms = get_field('available_moji');
if (empty($avai_moji_terms)) {
    $avai_moji_terms = get_the_terms(get_the_ID(), 'available_moji');
}
$attr_icon_html = get_term_icon_html($chara_data_taxo['attribute'], 'icon-attr');
$attr_slug = $chara_data_taxo['attribute']->slug;
$attr_name = $chara_data_taxo['attribute']?->name ?? '未入力'; //属性
$species_label = $chara_data_taxo['species']?->name ?? '未入力'; //種族
$rarity_label = $chara_data_taxo['rarity']?->name ?? 'なし'; //レアリティ
//$avai_moji_terms = $chara_data_taxo['available_moji']; //使用可能文字(なぜかget_fieldがうまくいかない)
//使用文字の処理
$avai_moji_label = get_terms_string($avai_moji_terms);
//グループについての特殊処理
$affiliation_label = get_primary_affiliation_name($chara_data_taxo['affiliation']);
//属性を表示名に変更
$attr_map = [
    'fire'  => '火',
    'water' => '水',
    'wood'  => '木',
    'light' => '光',
    'dark'  => '闇',
    'void'  => '冥',
    'heaven' => '天',
];

//$attr_label = $attr_map[$chara_data['attribute']] ?? $chara_data['attribute'];

//種族を表示名に変更
$species_map = [
    'god'      => '神',
    'demon'    => '魔',
    'hero'     => '英',
    'dragon'   => '龍',
    'beast'    => '獣',
    'spirit'   => '霊',
    'artifact' => '物',
    'yokai'    => '妖',

];
//$species_label = $species_map[$chara_data['species']] ?? $chara_data['species'];

//グループ名を表示名に変更
//レジェンド・スペシャルなどを表示名に変更
//$rarity_key = $chara_data['rarity'];
$rarity_map = [
    'none'    => 'なし',
    'special' => 'スペシャル',
    'legend'  => 'レジェンド',
    'grand'   => 'グランド',
];
//$rarity_label = '';
//if (!empty($rarity_key) && $rarity_key !== 'none') {
//    $rarity_label = $rarity_map[$rarity_key] ?? '';
//}



// 基本ターゲット名の日本語変換 
$target_map = [
    'single_oppo' => '敵単体',
    'all_oppo'    => '敵全体',
    'random_oppo' => 'ランダムな敵',
    'all_ally'    => '味方全体',
    'limited_ally' => '味方',
    'hand_ally'   => '手札のコトダマン',
    'limited_hand' => '手札のコトダマン',
    'self'        => '自身',
];
// 状態異常の変換マップ
$status_map = [
    'poison'    => '毒',
    'sleep'     => '睡眠',
    'curse'     => '呪い',
    'confusion' => '混乱',
    'pollution' => '汚染',
    'burn'      => '炎上',
    'remodel'   => '改造',
    'weakness'  => '衰弱',
    'mutation'  => '変異',
    'erasure'   => '消去',
    'all'       => '全て', // ←これを忘れずに入れておくと便利です
];
?>

<?php
// --- 追加データの取得（表示直前で取得） ---
$wiki_id = get_field('wiki_id');
$image_id = get_field('character_image');
// 画像タグを生成（サイズは'full'で取得し、CSSで調整します）
$image_html = wp_get_attachment_image($image_id, 'full', false, ['class' => 'chara-img']);
?>
<!-- 基本データの表示処理 -->
<div class="character-detail">

    <div class="character-visual">
        <?php if ($image_html): ?>
            <div class="img-box">
                <?php echo $image_html; ?>
            </div>
        <?php else: ?>
            <div class="img-box no-image">
                <p>NO IMAGE</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="character-status">

        <div class="chara-header">
            <h1 class="chara-title"><?php the_title(); ?></h1>
            <?php if ($wiki_id): ?>
                <p class="wiki-id-meta">Wiki ID: <?php echo $wiki_id; ?></p>
            <?php endif; ?>
        </div>

        <div class="spec-table">

            <dl class="spec-row">
                <dt>レア</dt>
                <dd><?php echo $rarity_label; ?></dd>
            </dl>

            <dl class="spec-row row-attribute">
                <dt>属性</dt>
                <dd>
                    <?php
                    // 属性データの取得
                    $term = $chara_data_taxo['attribute'];

                    if ($term):
                        // タクソノミーに紐付いている画像をHTMLタグごと取得
                        // 第2引数でCSSクラス名 'attr-icon-img' を指定
                        $icon_html = get_term_icon_html($term, 'attr-icon-img');

                        if ($icon_html):
                            // 画像があれば表示
                            echo $icon_html;
                        else:
                            // 万が一画像が設定されていない場合は、文字（火、水など）を表示
                            echo $term->name;
                        endif;

                    else:
                        // 属性自体が設定されていない場合
                        echo '未入力';
                    endif;
                    ?>
                </dd>
            </dl>

            <dl class="spec-row">
                <dt>種族</dt>
                <dd><?php echo $species_label; ?></dd>
            </dl>

            <dl class="spec-row">
                <dt>所属</dt>
                <dd><?php echo $affiliation_label; ?></dd>
            </dl>

            <dl class="spec-row">
                <dt>HP</dt>
                <dd><?php echo $chara_data_field['hp']; ?></dd>
            </dl>

            <dl class="spec-row">
                <dt>ATK</dt>
                <dd><?php echo $chara_data_field['atk']; ?></dd>
            </dl>

            <dl class="spec-row full-width">
                <dt>文字</dt>
                <dd class="moji-list"><?php echo $avai_moji_label; ?></dd>
            </dl>

            <dl class="spec-row full-width">
                <dt>進化前</dt>
                <dd><?php echo $chara_data_field['pre_evo_name'] ? $chara_data_field['pre_evo_name'] : '-'; ?></dd>
            </dl>

        </div>
    </div>
</div>


<?php
// ACFからわざデータを取得
$waza_data = get_field('waza_loop');

//ワザの表示処理
// ガード処理：データがある時だけ実行
if (!empty($waza_data)) {

    echo '<div class="waza-list">'; // デザイン用の箱

    foreach ($waza_data as $item) {

        // --- わざデータの取り出し ---
        $c_type  = $item['condition_type'];
        $c_val   = $item['condition_value'];

        $eff_type   = $item['waza_type'];   // 攻撃、回復など
        $target_key = $item['waza_target']; // targetのキー
        $detail_type = $item['waza_target_detail'];
        $eff_val    = $item['waza_value'];  // 数値
        $turn_count = $item['turn_count']; //バフデバフのターン数
        $waza_value_last = $item['waza_value_last']; //最終段の倍率
        $hit_count  = $item['hit_count'];   // 回数
        $target_status_key = $item['target_status']; //状態異常バリアで防ぐ状態異常
        $eff_attr_obj = $item['attack_attr']; //攻撃属性のキー

        //ターン数表示用テキスト
        $turn_text = "";
        if ($turn_count) {
            $turn_text = "{$turn_count}ターンの間、";
        }

        // キーを取得したものを変換する（攻撃属性、状態異常）
        $attack_attr = is_object($eff_attr_obj) ? $eff_attr_obj->name : '未入力';
        $target_status = isset($target_map[$target_status_key]) ? $target_map[$target_status_key] : '(未入力)';

        //対象についての特別処理
        // 3. 詳細（絞り込み）部分の文章作成
        // ■ 修正：詳細（絞り込み）部分の文章作成
        $detail_text = "";

        if (!empty($detail_type) && $detail_type !== 'none') {

            // フィールド名を動的に決定（例: target_detail_attr, target_detail_group）
            $suffix = ($detail_type === 'group') ? 'group' : $detail_type;
            $target_field_name = 'target_detail_' . $suffix;

            $joined_names = get_terms_string($item[$target_field_name]);
            // 文言の組み立て
            switch ($joined_names) {
                case 'attr':
                    $detail_text = "{$joined_names}属性の";
                    break;
                case 'species':
                    $detail_text = "{$joined_names}種族の";
                    break;
                case 'group':
                    $detail_text = "{$joined_names}グループに属する";
                    break;
                case 'other':
                    $detail_text = "{$joined_names}の";
                    break;
            }
        }
    }
    // 基本ターゲット名を日本語に変換
    $base_target_name = $target_map[$target_key] ?? '';

    // 「火属性・」＋「味方全体」のように繋げる
    $target_name = $detail_text . $base_target_name;


    // --- 「条件」の文章作成 ---
    $cond_text = "";
    if (!empty($c_type) && $c_type !== 'none') {
        switch ($c_type) {
            case 'char':
                $cond_text = "文字「{$c_val}」〜を含む言葉を作った時、";
                break;
            case 'comb':
                $cond_text = "{$c_val}コンボ以上の時、";
                break;
            case 'theme':
                $cond_text = "「{$c_val}」テーマのことばを作った時、";
                break;
            case 'attr':
                $cond_text = "{$c_val}属性の時、";
                break;
            case 'hpcond':
                $cond_text = "HP{$c_val}の時、";
                break;
            case 'group':
                $cond_text = "同時に「{$c_val}」のコトダマンがわざ・すごわざを発動した時、";
                break;
            case 'other':
                $cond_text = "{$c_val}の時、";
                break;
        }
    }


    // --- 「効果」の文章作成 ---
    $effect_text = "";
    if (empty($eff_val)) $eff_val = '(未入力)';

    if (!empty($eff_type)) {
        switch ($eff_type) {

            // ■ 攻撃系
            case 'attack':
            case 'converged_attack':
                // 攻撃回数の処理（空欄なら1にする）
                $hit_count = $item['hit_count'] ?? 1;

                $atk_name = ($eff_type === 'converged_attack') ? '収束攻撃' : '攻撃';

                if ($hit_count > 1) {
                    // 連続攻撃
                    if ($waza_value_last > 0) {
                        $hit_count = $hit_count - 1;
                        $effect_text = "{$target_name}に{$eff_val}倍の{$attack_attr}属性の{$hit_count}回連続攻撃＋{$waza_value_last}倍の{$attack_attr}属性攻撃";
                    } else {
                        $effect_text = "{$target_name}に{$eff_val}倍の{$attack_attr}属性の{$hit_count}回連続攻撃";
                    }
                } else {
                    // 単発
                    $effect_text = "{$target_name}に{$eff_val}倍の{$attack_attr}属性の{$atk_name}";
                }
                break;

            // ■ 回復（対象不要）
            case 'heal':
                $effect_text = "HPをATK×{$eff_val}回復";
                break;

            // ■ 攻撃バフ/デバフ
            case 'atk_buff':
                $effect_text = "{$target_name}に{$turn_text}ATK{$eff_val}段階UPを付与";
                break;
            case 'atk_debuff':
                $effect_text = "{$target_name}に{$turn_text}ATK{$eff_val}段階DOWNを付与";
                break;

            // ■ 防御バフ/デバフ
            case 'def_buff':
                $effect_text = "{$target_name}に{$turn_text}DEF{$eff_val}段階UPを付与";
                break;
            case 'def_debuff':
                $effect_text = "{$target_name}に{$turn_text}DEF{$eff_val}段階DOWNを付与";
                break;

            // ■ その他
            case 'taunt':
                $effect_text = "{$target_name}にターゲット集中{$eff_val}を付与";
                break;
            case 'barrier':
                $effect_text = "{$target_name}に1回ダメージを無効化するバリアを展開";
                break;
            case 'status_barrier':
                $effect_text = "{$target_name}に{$target_status}を無効化するバリアを展開";
                break;
            case 'battle_field':
                $field_text = [];
                foreach ($item['battle_field_loop'] as $field_item) {
                    $category = $field_item['battle_field_target'];
                    $value = $field_item['battle_field_value'];
                    $target_name_str = '';
                    $suffix = '';
                    $raw_targets = null;
                    // カテゴリごとに場所を変えてオブジェクトを取得
                    switch ($category) {
                        case 'attribute':
                            $raw_targets = $field_itme['battle_field_attr'];
                            $suffix = '属性';
                            break;
                        case 'species':
                            $raw_targets = $field_itme['battle_field_species'];
                            $suffix = '種族';
                            break;
                        case 'affiliation':
                            $raw_targets = $field_itme['battle_field_affiliation'];
                            $suffix = '';
                            break;
                        case 'moji':
                            $raw_targets = $field_itme['battle_field_moji'];
                            $suffix = '';
                            break;
                    }

                    // オブジェクトから名前を出して並べる
                    if ($raw_targets) {
                        if (is_array($raw_targets)) {
                            $name = wp_list_pluck($raw_targets, 'name'); //オブジェクトから名前を取り出す
                            $target_name_str = implode('・', $name); //配列を並べて文字列にする
                        } elseif (is_object($raw_targets)) {
                            $target_name_str = $raw_targets->name; //対象が一つならオブジェクトから名前を出すだけ
                        }
                    }

                    if (!empty($target_name_str)) {
                        $display_part = '';

                        if ($category === 'group' || $category === 'moji') {
                            // パターンA:グループ・文字の場合
                            // 配列の中身すべてに「」をつける
                            $formatted_names = array_map(function ($n) {
                                return "「{$n}」";
                            }, $target_name_str);

                            // 区切り文字なしで連結
                            $display_part = implode('', $formatted_names);
                        } else {
                            // パターンB:属性・種族の場合
                            // 「・」でつなげて、最後に接尾辞をつける
                            $display_part = implode('・', $target_name_str) . $suffix;
                        }
                        $field_text[] = "{$display_part}の火力{$value}%UP";
                    }
                }

                $detail_text = implode('、', $field_text);
                $display_text = $detail_text ? "{$detail_text}のフィールドを展開" : "フィールドを展開";
                $effect_text = "{$turn_text}{$display_text}";
                break;
        }
    }

    // ---  わざの表示 ---
    echo '<div class="skill-card">';
    echo '<span class="skill-badge badge-waza">わざ</span>';

    // 条件がある時だけ表示
    if ($cond_text) {
        echo '<div class="skill-row">';
        echo '<span class="label-tag tag-cond">条件</span>';
        echo '<span class="skill-text">' . $cond_text . '</span>';
        echo '</div>';
    }

    // 効果
    echo '<div class="skill-row">';
    echo '<span class="label-tag tag-effect">効果</span>';
    echo '<span class="skill-text">' . $effect_text . '</span>';
    echo '</div>';
    echo '</div>';
} // end foreach

echo '</div>'; // 箱を閉じる
?>

<!-- すごわざの表示処理 -->
<div class="sugowaza-list"> <!-- デザイン用の箱
    // 1. 親リピーター（発動パターンのリスト）を取得
-->
    <?php
    $sugowaza_data = get_field('sugowaza_loop');
    if ($sugowaza_data) {
        //すごわざのデータ整理用
        $main_trigger_text = '';
        $grouped_effects = [];
        foreach ($sugowaza_data as $item) {

            // --- すごわざデータの取り出し --
            $c_type  = $item['condition_type'];
            $c_val   = $item['condition_value'];

            $eff_type   = $item['waza_type'];   // 攻撃、回復など
            $target_key = $item['waza_target']; // targetのキー
            $detail_type = $item['waza_target_detail'];
            $eff_val    = $item['waza_value'];  // 数値
            $turn_count = $item['turn_count']; //バフデバフのターン数
            $waza_value_last = $item['waza_value_last']; //最終段の倍率
            $hit_count  = $item['hit_count'];   // 回数
            $target_status_key = $item['target_status']; //状態異常バリアで防ぐ状態異常
            $eff_attr_obj = $item['attack_attr']; //攻撃属性のキー

            //ターン数表示用テキスト
            $turn_text = "";
            if ($turn_count) {
                $turn_text = "{$turn_count}ターンの間、";
            }

            // すごわざ発動条件の表示処理
            if (empty($main_trigger_text)) {
                $sugowaza_patterns = $item['sugo_cond_pattern_loop'];
                $or_texts = [];

                if (!empty($sugowaza_patterns)) {

                    // --- 外側のループ（ORの関係） ---
                    foreach ($sugowaza_patterns as $pattern) {

                        // 2. 子リピーター（条件の組み合わせ）を取得
                        $conditions = $pattern['sugo_cond_loop'];
                        $and_texts = [];

                        if (!empty($conditions)) {

                            // --- 内側のループ（ANDの関係） ---
                            foreach ($conditions as $cond) {

                                $type = $cond['sugo_cond_type'];
                                $val  = $cond['sugo_cond_val'];

                                // カンマ区切りの値をリスト化＆整形（「い,ぃ」→「い」または「ぃ」）
                                $vals = explode(',', $val);
                                $formatted_vals = [];
                                foreach ($vals as $v) {
                                    $formatted_vals[] = trim($v); // 空白除去のみ（カッコはswitch内で調整）
                                }

                                // 値が複数ある場合の連結文字（デフォルトは「または」）
                                $join_char = 'または';
                                $val_text  = '';

                                switch ($type) {
                                    // 文字数
                                    case 'char_count':
                                        $and_texts[] = "{$val}文字以上";
                                        break;

                                    // コンボ数
                                    case 'combo':
                                        $and_texts[] = "{$val}コンボ以上";
                                        break;

                                    // テーマ指定
                                    case 'theme':
                                        $and_texts[] = "「{$val}」テーマ";
                                        break;

                                    // 頭文字指定（「い」〜 で始まる）
                                    case 'start_char':
                                        // 値を「」で囲む
                                        $f_vals = array_map(function ($v) {
                                            return "「{$v}」";
                                        }, $formatted_vals);
                                        $val_text = implode($join_char, $f_vals);
                                        $and_texts[] = "文字{$val_text}〜で始まる";
                                        break;

                                    // 末尾指定（〜「い」 で終わる）
                                    case 'end_char':
                                        $f_vals = array_map(function ($v) {
                                            return "「{$v}」";
                                        }, $formatted_vals);
                                        $val_text = implode($join_char, $f_vals);
                                        $and_texts[] = "文字〜{$val_text}で終わる";
                                        break;

                                    // 含まれる文字指定
                                    case 'char_contain':
                                        $f_vals = array_map(function ($v) {
                                            return "「{$v}」";
                                        }, $formatted_vals);
                                        $val_text = implode($join_char, $f_vals);
                                        $and_texts[] = "文字{$val_text}を含む";
                                        break;
                                }
                            }
                        }

                        // 3. 内側を「かつ」で結合 (AND)
                        if (!empty($and_texts)) {
                            $or_texts[] = implode(' <span class="cond-and"> </span> ', $and_texts);
                        }
                    }
                }
                if (!empty($or_texts)) {
                    $main_trigger_text = implode(' <span class="cond-or">/</span> ', $or_texts);
                }
            }

            //すごわざ内容の表示
            // キーを取得したものを変換する（攻撃属性、状態異常）
            $attack_attr = is_object($eff_attr_obj) ? $eff_attr_obj->name : '未入力';
            $target_status = isset($target_map[$target_status_key]) ? $target_map[$target_status_key] : '(未入力)';

            //対象についての特別処理

            // 3. 詳細（絞り込み）部分の文章作成
            // ■ 修正：詳細（絞り込み）部分の文章作成
            $detail_text = "";

            if (!empty($detail_type) && $detail_type !== 'none') {

                // フィールド名を動的に決定（例: target_detail_attr, target_detail_group）
                $suffix = ($detail_type === 'group') ? 'group' : $detail_type;
                $target_field_name = 'target_detail_' . $suffix;

                $joined_names = get_terms_string($item[$target_field_name]);

                // 文言の組み立て
                switch ($detail_type) {
                    case 'attr':
                        $detail_text = "{$joined_names}属性の";
                        break;
                    case 'species':
                        $detail_text = "{$joined_names}種族の";
                        break;
                    case 'group':
                        $detail_text = "{$joined_names}グループに属する";
                        break;
                    case 'other':
                        $detail_text = "{$joined_names}の";
                        break;
                }
            }


            // 基本ターゲット名を日本語に変換
            $base_target_name = $target_map[$target_key] ?? '';

            // 「火属性・」＋「味方全体」のように繋げる
            $target_name = $detail_text . $base_target_name;


            // --- 「追加条件」の文章作成 ---
            $cond_text = "";
            if (!empty($c_type) && $c_type !== 'none') {
                switch ($c_type) {
                    case 'char':
                        $cond_text = "文字「{$c_val}」〜を含む言葉を作った時、";
                        break;
                    case 'comb':
                        $cond_text = "{$c_val}コンボ以上の時、";
                        break;
                    case 'theme':
                        $cond_text = "「{$c_val}」テーマのことばを作った時、";
                        break;
                    case 'attr':
                        $cond_text = "{$c_val}属性の時、";
                        break;
                    case 'hpcond':
                        $cond_text = "HP{$c_val}の時、";
                        break;
                    case 'group':
                        $cond_text = "同時に「{$c_val}」のコトダマンがわざ・すごわざを発動した時、";
                        break;
                    case 'other':
                        $cond_text = "{$c_val}の時、";
                        break;
                }
            }


            // --- 「効果」の文章作成 ---
            $effect_text = "";
            if (empty($eff_val)) $eff_val = '(未入力)';

            if (!empty($eff_type)) {
                switch ($eff_type) {

                    // ■ 攻撃系
                    case 'attack':
                    case 'converged_attack':
                        // 攻撃回数の処理（空欄なら1にする）
                        $hit_count = $item['hit_count'] ?? 1;

                        $atk_name = ($eff_type === 'converged_attack') ? '収束攻撃' : '攻撃';

                        if ($hit_count > 1) {
                            // 連続攻撃
                            if ($waza_value_last > 0) {
                                $hit_count = $hit_count - 1;
                                $effect_text = "{$target_name}に{$eff_val}倍の{$attack_attr}属性の{$hit_count}回連続攻撃＋{$waza_value_last}倍の{$attack_attr}属性攻撃";
                            } else {
                                $effect_text = "{$target_name}に{$eff_val}倍の{$attack_attr}属性の{$hit_count}回連続攻撃";
                            }
                        } else {
                            // 単発
                            $effect_text = "{$target_name}に{$eff_val}倍の{$attack_attr}属性の{$atk_name}";
                        }
                        break;

                    // ■ 回復（対象不要）
                    case 'heal':
                        $effect_text = "HPをATK×{$eff_val}回復";
                        break;

                    // ■ 攻撃バフ/デバフ
                    case 'atk_buff':
                        $effect_text = "{$target_name}に{$turn_text}ATK{$eff_val}段階UPを付与";
                        break;
                    case 'atk_debuff':
                        $effect_text = "{$target_name}に{$turn_text}ATK{$eff_val}段階DOWNを付与";
                        break;

                    // ■ 防御バフ/デバフ
                    case 'def_buff':
                        $effect_text = "{$target_name}に{$turn_text}DEF{$eff_val}段階UPを付与";
                        break;
                    case 'def_debuff':
                        $effect_text = "{$target_name}に{$turn_text}DEF{$eff_val}段階DOWNを付与";
                        break;

                    // ■ その他
                    case 'taunt':
                        $effect_text = "{$target_name}にターゲット集中{$eff_val}を付与";
                        break;
                    case 'barrier':
                        $effect_text = "{$target_name}に1回ダメージを無効化するバリアを展開";
                        break;
                    case 'status_barrier':
                        $effect_text = "{$target_name}に{$target_status}を無効化するバリアを展開";
                        break;
                    case 'battle_field':
                        $field_text = [];
                        foreach ($item['battle_field_loop'] as $field_item) {
                            $category = $field_item['battle_field_target'];
                            $value = $field_item['battle_field_value'];
                            $suffix = '';
                            $raw_targets = null;
                            // カテゴリごとに場所を変えてオブジェクトを取得
                            switch ($category) {
                                case 'attribute':
                                    $raw_targets = $field_item['battle_field_attr'];
                                    $suffix = '属性';
                                    break;
                                case 'species':
                                    $raw_targets = $field_item['battle_field_species'];
                                    $suffix = '種族';
                                    break;
                                case 'affiliation':
                                    $raw_targets = $field_item['battle_field_affiliation'];
                                    $suffix = '';
                                    break;
                                case 'moji':
                                    $raw_targets = $field_item['battle_field_moji'];
                                    $suffix = '';
                                    break;
                            }

                            $names = [];
                            // オブジェクトから名前を出して並べる
                            if ($raw_targets) {
                                if (is_array($raw_targets)) {
                                    $names = wp_list_pluck($raw_targets, 'name'); //オブジェクトから名前を取り出す
                                } elseif (is_object($raw_targets)) {
                                    $names = [$raw_targets->name]; //対象が一つならオブジェクトから名前を出すだけ
                                }
                            }

                            if (!empty($names)) {
                                $display_part = '';

                                if ($category === 'group' || $category === 'moji') {
                                    // パターンA:グループ・文字の場合
                                    // 配列の中身すべてに「」をつける
                                    $formatted_names = array_map(function ($n) {
                                        return "「{$n}」";
                                    }, $names);

                                    // 区切り文字なしで連結
                                    $display_part = implode('', $formatted_names);
                                } else {
                                    // パターンB:属性・種族の場合
                                    // 「・」でつなげて、最後に接尾辞をつける
                                    $display_part = implode('・', $names) . $suffix;
                                }
                                $field_text[] = "{$display_part}の火力{$value}%UP";
                            }
                        }

                        $detail_text = implode('、', $field_text);
                        $display_text = $detail_text ? "{$detail_text}のフィールドを展開" : "フィールドを展開";
                        $effect_text = "{$turn_text}{$display_text}";
                        break;
                }
            }

            //わざ効果文のグルーピング
            if ($effect_text) {
                $key = empty($cond_text) ? 'base' : $cond_text;
                $grouped_effects[$key][] = $effect_text;
            }
        } //sugowaza_loop end

        // ---  わざの表示 ---
        echo '<div class="skill-card">';
        echo '<span class="skill-badge badge-sugo">すごわざ</span>';

        // A. 発動条件（青ラベル）
        if ($main_trigger_text) {
            echo '<div class="skill-row">';
            echo '<span class="label-tag tag-cond">条件</span>';
            echo '<span class="skill-text">' . $main_trigger_text . '</span>';
            echo '</div>';
        }

        // B. 効果リスト（赤ラベル）
        if (!empty($grouped_effects)) {
            echo '<div class="skill-row">';
            echo '<span class="label-tag tag-effect">効果</span>';
            echo '<div class="skill-text-block">'; // 縦並び用の箱

            $counter = 1; // 番号カウンタ

            // 箱ごとに取り出して表示
            foreach ($grouped_effects as $cond => $effects) {

                // 同じ箱の中の効果を「＋」でつなげる（一文にする）
                $combined_effect = implode('＋', $effects);

                echo '<div class="skill-effect-line">';

                // 番号を表示 (1), (2)...
                echo "<span class='effect-num'>({$counter}) </span>";

                // 追加条件があれば表示
                if ($cond !== 'base') {
                    echo "<span class='effect-cond-text'>{$cond}</span>";
                }

                // 効果を表示
                echo $combined_effect;

                echo '</div>';
                $counter++;
            }

            echo '</div>'; // skill-text-block close
            echo '</div>'; // skill-row close
        }

        echo '</div>'; // card close
    }
    ?>
</div>

<?php get_footer(); ?>