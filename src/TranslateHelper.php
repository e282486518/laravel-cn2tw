<?php

namespace e282486518\LaravelCn2Tw;

class TranslateHelper
{

    /**
     * 简体中文转繁体中文（高效版）
     *
     * 使用方式:
     * $map = StringHelper::addMapFile();
     * $str = StringHelper::cn2tw('这里是测试的简体中文转化成繁体', $map)
     *
     * @param string $str 简体字符串
     * @param array|null $map 简繁映射数组
     * @return string 繁体字符串
     */
    public static function cn2tw(string $str, array $map = null): string
    {
        if (empty($str)) {
            return '';
        }
        if (empty($map)) {
            $map = self::addMapFile();
        }
        // 按字符拆分简体字符串（支持 UTF-8）
        $chars = mb_str_split($str, 1, 'UTF-8');
        $traditional = '';

        // 逐字符转换
        foreach ($chars as $char) {
            // 只对简体中文字符进行映射表查询
            if (self::isChineseChar($char) && isset($map[$char])) {
                $traditional .= $map[$char];
            } else {
                $traditional .= $char;
            }
        }

        return $traditional;
    }

    // 判断是否简体中文
    public static function isChineseChar($char): bool
    {
        // 关键修复：使用mb_ord()获取多字节字符的Unicode码点
        $charCode = mb_ord($char, 'UTF-8');

        // 检查是否为无效字符
        if ($charCode === false) {
            return false;
        }

        // 中文Unicode范围判断
        return (
            ($charCode >= 0x4E00 && $charCode <= 0x9FFF) ||      // 基本汉字区
            ($charCode >= 0x3400 && $charCode <= 0x4DBF) ||      // 扩展A区
            ($charCode >= 0x20000 && $charCode <= 0x2A6DF)       // 扩展B区
        );
    }

    public static function addMapFile () 
    {
        return require_once 'dict_cn2tw.php';
    }

}
