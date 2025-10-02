# 学習メモ共有アプリ

## 概要
学習した内容をメモとして保存・共有できるWebアプリケーションです。  
ユーザー登録後、メモの作成・編集・削除・検索・タグ付けが可能で、公開範囲の設定により他ユーザーとの共有も行えます。  
学習記録を効率的に整理・活用できることを目的としています。

---

## 要件定義・DB設計
以下のGoogleスプレッドシートにて管理しています：  
👉 [要件定義・DB設計シート](https://docs.google.com/spreadsheets/d/1cQ0YuwI7r4e35SiF9FsShm7sVHybvnXwVTKkzoO2fT4/edit?usp=sharing)

---

## UI設計書
以下のGoogleドキュメントにてUI設計をまとめています：  
👉 [UI設計書](https://docs.google.com/document/d/1sli1YUbsHRsACD_xLY-0enlOrDzFdcTQmG_QHbSddy0/edit?usp=sharing)

---

## 使用技術
- **バックエンド**: FuelPHP  
- **フロントエンド**: Knockout.js  
- **データベース**: MySQL  
- **開発環境**: Docker  

---

## 機能一覧
- ユーザー登録 / ログイン / ログアウト  
- メモの作成・編集・削除  
- タグ付け機能（カンマ区切り入力 → 自動でタグ登録）  
- 公開 / 非公開設定（自分専用、または全体共有）  
- メモ検索（キーワード・タグ別）  

---

## セットアップ方法
1. リポジトリをクローン
   ```bash
   git clone https://github.com/nagipuyo/share-memo.git
   cd share-memo
