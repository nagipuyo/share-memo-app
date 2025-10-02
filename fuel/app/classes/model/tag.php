<?php

/**
 * Model_Tag
 * - tags / note_tags テーブルを操作する Model
 */
class Model_Tag extends \Model
{
    /**
     * タグ文字列を正規化して配列に
     */
    public static function normalize($raw)
    {
        $raw = (string) $raw;
        if ($raw === '') return array();

        $parts = explode(',', $raw);
        $tags = array();
        foreach ($parts as $p) {
            $p = trim(mb_convert_kana($p, 's')); // 全角スペース→半角
            if ($p !== '') $tags[] = $p;
        }
        return array_values(array_unique($tags));
    }

    /**
     * ノートID配列に対応するタグ一覧マップを返す
     * [note_id => ['tag1','tag2',...]]
     */
    public static function map_for_note_ids(array $note_ids)
    {
        $map = array();
        if (empty($note_ids)) return $map;

        $rows = \DB::select('nt.note_id','t.name')
            ->from(array('note_tags','nt'))
            ->join(array('tags','t'),'INNER')->on('t.id','=','nt.tag_id')
            ->where('nt.note_id','in',$note_ids)
            ->order_by('t.name','ASC')
            ->execute()
            ->as_array();

        foreach ($rows as $r) {
            $map[$r['note_id']][] = $r['name'];
        }
        return $map;
    }

    /**
     * 単一ノートのタグCSV文字列を作成
     */
    public static function csv_for_note($note_id)
    {
        $rows = \DB::select('t.name')
            ->from(array('note_tags','nt'))
            ->join(array('tags','t'),'INNER')->on('t.id','=','nt.tag_id')
            ->where('nt.note_id','=',$note_id)
            ->order_by('t.name','ASC')
            ->execute()
            ->as_array();

        return implode(', ', array_column($rows, 'name'));
    }

    /**
     * タグ配列を upsert し、note_tags を貼り直す
     */
    public static function save_for_note($note_id, array $tag_names)
    {
        // 既存の紐付け削除
        \DB::delete('note_tags')->where('note_id', $note_id)->execute();
        if (empty($tag_names)) return;

        // 既存タグ一覧
        $existing = \DB::select()
            ->from('tags')
            ->where('name', 'in', $tag_names)
            ->execute()
            ->as_array('name','id');

        foreach ($tag_names as $name) {
            if (isset($existing[$name])) {
                $tag_id = (int) $existing[$name];
            } else {
                list($tag_id,) = \DB::insert('tags')->set(array('name'=>$name))->execute();
                $existing[$name] = $tag_id;
            }

            \DB::insert('note_tags')->set(array(
                'note_id' => (int) $note_id,
                'tag_id'  => (int) $tag_id,
            ))->execute();
        }
    }
}
