<?php
$telegram_ip_ranges = [
    ['lower' => '149.154.160.0', 'upper' => '149.154.175.255'],
    ['lower' => '91.108.4.0',    'upper' => '91.108.7.255'],
];
$ip_dec = (float) sprintf("%u", ip2long($_SERVER['REMOTE_ADDR']));
$ok = false;
foreach ($telegram_ip_ranges as $telegram_ip_range) if (!$ok) {
    $lower_dec = (float) sprintf("%u", ip2long($telegram_ip_range['lower']));
    $upper_dec = (float) sprintf("%u", ip2long($telegram_ip_range['upper']));
    if ($ip_dec >= $lower_dec and $ip_dec <= $upper_dec) $ok = true;
}
if (!$ok) echo("Are You Sure ?");
error_reporting(0);
include_once "config.php";
$db = mysqli_connect('localhost', $databaseUser, $databasePass, $databaseName);
date_default_timezone_set('Asia/Tehran');
$date = date('Y/m/d | H:i:s');
#==================================================# Function up #==================================================#
function MBot($method, $datas = [])
{
    $url = "https://api.telegram.org/bot" . API_TOKEN . "/" . $method;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);
    $res = curl_exec($ch);
    if (curl_error($ch)) {
        var_dump(curl_error($ch));
    } else {
        return json_decode($res);
    }
}
#==================================================#
function sendMessage($chat_id, $text, $parse_mode = '', $keyboard = '', $message_id = '')
{
    return MBot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => $parse_mode,
        'disable_web_page_preview' => true,
        'reply_markup' => $keyboard,
        'reply_to_message_id' => $message_id
    ]);
}
#==================================================#
function SendPhoto($chat_id, $photo, $caption, $message_id = '', $parse_mode = '', $keyboard = '')
{
    return MBot('SendPhoto', [
        'chat_id' => $chat_id,
        'photo' => $photo,
        'caption' => $caption,
        'reply_markup' => $keyboard,
        'parse_mode' => $parse_mode,
        'reply_to_message_id' => $message_id
    ]);
}
#==================================================#
function sendDocument($chat_id, $document, $caption, $message_id = '', $parse_mode = '', $keyboard = '')
{
    return MBot('sendDocument', [
        'chat_id' => $chat_id,
        'document' => $document,
        'caption' => $caption,
        'reply_markup' => $keyboard,
        'parse_mode' => $parse_mode,
        'reply_to_message_id' => $message_id
    ]);
}
function sendVideo($chat_id, $video, $caption, $message_id = '', $parse_mode = '', $keyboard = '')
{
    return MBot('sendVideo', [
        'chat_id' => $chat_id,
        'video' => $video,
        'caption' => $caption,
        'reply_markup' => $keyboard,
        'parse_mode' => $parse_mode,
        'reply_to_message_id' => $message_id
    ]);
}
function sendVoice($chat_id, $voice, $caption, $message_id = '', $parse_mode = '', $keyboard = '')
{
    return MBot('sendVoice', [
        'chat_id' => $chat_id,
        'voice' => $voice,
        'caption' => $caption,
        'reply_markup' => $keyboard,
        'parse_mode' => $parse_mode,
        'reply_to_message_id' => $message_id
    ]);
}
function sendAudio($chat_id, $audio, $caption, $message_id = '', $parse_mode = '', $keyboard = '')
{
    return MBot('sendAudio', [
        'chat_id' => $chat_id,
        'audio' => $audio,
        'caption' => $caption,
        'reply_markup' => $keyboard,
        'parse_mode' => $parse_mode,
        'reply_to_message_id' => $message_id
    ]);
}

#==================================================#

function sendSticker($chat_id, $sticker, $caption, $message_id = '', $parse_mode = '', $keyboard = '')
{
    return MBot('sendSticker', [
        'chat_id' => $chat_id,
        'sticker' => $sticker,
        'caption' => $caption,
        'reply_markup' => $keyboard,
        'parse_mode' => $parse_mode,
        'reply_to_message_id' => $message_id
    ]);
}
#==================================================#
function editMessageText($chat_id, $message_id, $text, $parse_mode = null, $keyboard = null)
{
    MBot('editMessageText', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => $text,
        'parse_mode' => $parse_mode,
        'reply_markup' => $keyboard,
        'disable_web_page_preview' => true,

    ]);
}

function editMessageReplyMarkup($chat_id, $message_id, $keyboard)
{
    MBot('editMessageReplyMarkup', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'reply_markup' => $keyboard,
    ]);
}
#==================================================#
function deleteMessage($chat_id, $message_id)
{
    MBot('deleteMessage', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
    ]);
}
#==================================================#
function ForwardMessage($KojaShe, $AzKoja, $KodomMSG)
{
    return MBot('ForwardMessage', [
        'chat_id' => $KojaShe,
        'from_chat_id' => $AzKoja,
        'message_id' => $KodomMSG,
    ]);
}
function answercallbackquery($callback_query_id, $text, $show_alert = true)
{
    MBot('answercallbackquery', [
        'callback_query_id' => $callback_query_id,
        'text' => $text,
        'show_alert' => $show_alert
    ]);
}
#==================================================#
function getChatMember($chat_id, $user_id)
{
    return MBot('getChatMember', [
        'chat_id' => $chat_id,
        'user_id' => $user_id
    ]);
}
#==================================================#
function exportChatInviteLink($chat_id)
{
    return MBot('exportChatInviteLink', [
        'chat_id' => $chat_id,
    ])->result;
}
#==================================================#
function getChat($chat_id)
{
    $result = MBot('getChat', [
        'chat_id' => $chat_id,
    ]);
    $invite_link = $result->result->invite_link ?: exportChatInviteLink($chat_id);
    $result->result->invite_link = $invite_link;
    return $result;
}
#==================================================#
function getUserProfilePhotos($from_id)
{
    return MBot("getUserProfilePhotos", [
        'user_id' => $from_id
    ])->result;
}
#==================================================#
function isJoin($from_id){

    global $db;
    global $usernamebot;
    $channels_sql = $db->query("SELECT * FROM `settings` WHERE `type` = 'lock' AND `type_id` != 'false'");
    if (mysqli_num_rows($channels_sql) >= 1) {
        while ($id = mysqli_fetch_assoc($channels_sql)) {
            $status = getChatMember($id['type_id'], $from_id)->result->status;
            $result[] = $status;
        }
        if (in_array("left", $result)) {
            return false;
        } else {
            return true;
        }
    } else {
        return true;
    }
}

#==================================================#
function joinSend($from_id, $file = null)
{
    global $db;
    global $usernamebot;
    $lockSQL = $db->query("SELECT * FROM `settings` WHERE `type` = 'lock' AND `type_id` != 'false' ");
    while ($row = mysqli_fetch_assoc($lockSQL)) {
        $lock = getChat($row['type_id']);
        $link = $row['columnTwo'] ?: $lock->result->invite_link;
        $title = $lock->result->title;
        if ($link) {
            if (getChatMember($row['type_id'], $from_id)->result->status == "left") {
                if ($link) {
                    $button[] = [['text' => "$title", 'url' => "$link"]];
                }
            } else continue;
        } else continue;
    }
    $button[] = [['text' => "عضو شدم ✅", 'callback_data' => "join_" . $file]];
    $button = json_encode(['inline_keyboard' => $button]);
    sendMessage($from_id, "❓ جهت استفاده از ربات ابتدا وارد قفل اسپانسر شوید.\n\n💡 پس عضویت بر روی « عضو شدم » کلیک کنید.", null, $button);

}
#==================================================#
function random($max = 10)
{
    $textChar = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz123456789';
    $textRandom = '';
    for ($i = 0; $i <= $max; $i++) {
        $textRandom .= $textChar[rand(0, strlen($textChar))];
    }
    return $textRandom;
}
#==================================================#
function convert($size)
{
    return round($size / pow(1024, ($i = floor(log($size, 1024)))), 2) . ' ' . ['', 'K', 'M', 'G', 'T', 'P'][$i] . 'B';
}
#==================================================#
function convertnum($num)
{
    $horoof = [
        1 => 'اول', 2 => 'دوم', 3 => 'سوم', 4 => 'چهارم', 5 => 'پنجم',
        6 => 'ششم', 7 => 'هفتم', 8 => 'هشتم', 9 => 'نهم', 10 => 'دهم',
        11 => 'یازدهم', 12 => 'دوازدهم', 13 => 'سیزدهم', 14 => 'چهاردهم', 15 => 'پانزدهم',
        16 => 'شانزدهم', 17 => 'هفدهم', 18 => 'هجدهم', 19 => 'نوزدهم', 20 => 'بیستم',
        21 => 'بیست و یکم', 22 => 'بیست و دوم', 23 => 'بیست و سوم', 24 => 'بیست و چهارم', 25 => 'بیست و پنجم'
    ];
    return $horoof[$num] ?? $num;
}
#==================================================#
function getPassKeyboard($current = ""){
    $keys = [];
    for ($i=1;$i<=9;$i++){
        $keys[floor(($i-1)/3)][] = [
            'text' => "$i", 
            'callback_data' => "pass_".$current.$i
        ];
    }
    return json_encode(['inline_keyboard' => $keys]);
}
#==================================================#
function doc($name)
{
    switch ($name) {
        case 'document':
            return "پرونده ( سند )";
            break;
        case 'video':
            return "ویدیو";
            break;
        case 'photo':
            return "عکس";
            break;
        case 'voice':
            return "ویس";
            break;
        case 'audio':
            return "موزیک";
            break;
        case 'sticker':
            return "استیکر";
            break;
        default:
            return "ناشناس ...";
            break;
    }
}


function extract_ids_with_regex($str, $unique = true) {
    preg_match_all('/(\d+)\s*\|/', $str, $matches);
    $ids = $matches[1] ?? [];
    return $unique ? array_values(array_unique($ids)) : $ids;
}
#=============================# SPAM #=============================#
function Spam($from_id)
{
    global $db;
    $spam_status = explode('|', mysqli_fetch_assoc($db->query("SELECT * FROM `user` WHERE `from_id` = '$from_id' "))['spam']);
    if ($spam_status) {
        if (strpos($spam_status[0], "spam") !== false) {
            if ($spam_status[1] >= time()) exit(false);
            else $spam_status = [1, time() + 2];
        } elseif (time() < $spam_status[1]) {
            if ($spam_status[0] + 1 > 4) {
                $time = time() + 120;
                $db->query("UPDATE `user` SET `spam` = 'spam|$time' WHERE `from_id` = '$from_id'");
                sendMessage($from_id, "جهت جلوگیری از اسپم ربات شما به مدت 2 دقیقه از ربات ما بلاک  شدید.⏳");
                exit(false);
            } else $spam_status = [$spam_status[0] + 1, $spam_status[1]];
        } else $spam_status = [1, time() + 2];
        $db->query("UPDATE `user` SET `spam` = '$spam_status[0]|$spam_status[1]' WHERE `from_id` = '$from_id'");
    } else {
        $time = time() + 2;
        $db->query("UPDATE `user` SET `spam` = '0|$time' WHERE `from_id` = '$from_id'");
    }
}#==================================================# updates #==================================================#
$update = json_decode(file_get_contents('php://input'));
$update1 = file_get_contents('php://input');

$message = $update->message;
$chat_id = $update->message->chat->id ?: $update->callback_query->message->chat->id;
$from_id = $update->message->from->id ?: $update->callback_query->from->id;
$text = $update->message->text ?: $update->channel_post->text;
$first_name = $update->message->from->first_name ?: $update->callback_query->from->first_name;
$last_name = $update->message->from->last_name ?: $update->callback_query->from->last_name;
$username = $update->message->from->username ?: $update->callback_query->from->username;
$type = $update->message->chat->type ?: $update->callback_query->message->chat->type ?: $update->channel_post->chat->type;
$message_id = $update->message->message_id ?: $update->callback_query->message->message_id;
$reply_message_id = $update->message->reply_to_message->message_id ?: $update->callback_query->message->reply_to_message->message_id;
$reply_from_id = $update->message->reply_to_message->chat->id ?: $update->callback_query->message->reply_to_message->chat->id;

$data = $update->callback_query->data;
$callback_query_text = $update->callback_query->message->text;

$gap_id = $update->message->chat->id ?: $update->callback_query->message->chat->id;
$channel_id = $update->channel_post->chat->id;
$channel_message_id = $update->channel_post->message_id;
$callback_query_id = $update->callback_query->id;
$forward_from_chat_id = $update->message->forward_from_chat->id;
$forward_from_chat_title = $update->message->forward_from_chat->title;
$forward_from_chat_type = $update->message->forward_from_chat->type;
$forward_from_chat_username = $update->message->forward_from_chat->username;

$profile = getUserProfilePhotos($from_id)->photos[0][0]->file_id;

$botInfo = MBot('getMe')->result;
$usernamebot = $botInfo->username;
$first_namebot = $botInfo->first_name;
$time = time();
#================================================== get data ==================================================#
$db->query("SET NAMES 'utf8'");
$db->set_charset('utf8mb4');

$user_sql = $db->query("SELECT * FROM `user` WHERE `from_id` = '{$from_id}' LIMIT 1");
$user = mysqli_fetch_assoc($user_sql);
$step = $user['step'];
$endks = intval($user['login_at']);
$endtime = date("h:i" , $endks);

#================================================== insert ==================================================#

if(mysqli_num_rows($db->query("SELECT * FROM `send`")) == 0) $db->query("INSERT INTO `send` (`step`, `text`, `from`, `user`) VALUES('', '', '', 0);");
if(mysqli_num_rows($db->query("SELECT * FROM `settings`")) == 0) $db->query("INSERT INTO `settings` (`type`, `type_id`, `columnOne`, `columnTwo`) VALUES ('admin', '$admin', 'main', '');");
if(mysqli_num_rows($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'")) == 0) $db->query("INSERT INTO `settings` (`type`, `type_id`, `columnOne`, `columnTwo`) VALUES ('caption', '', '', '');");
if(mysqli_num_rows($db->query("SELECT * FROM `settings` WHERE `type` = 'seen_link'")) == 0) $db->query("INSERT INTO `settings` (`type`, `type_id`, `columnOne`, `columnTwo`) VALUES ('seen_link', '', '', '');");
if(mysqli_num_rows($db->query("SELECT * FROM `settings` WHERE `type` = 'ads'")) == 0) $db->query("INSERT INTO `settings` (`type`, `type_id`, `columnOne`, `columnTwo`) VALUES ('ads', '', '', '');");
if(mysqli_num_rows($db->query("SELECT * FROM `settings` WHERE `type` = 'del'")) == 0) $db->query("INSERT INTO `settings` (`type`, `type_id`, `columnOne`, `columnTwo`) VALUES ('del', '', '', '');");

$admin_sql = $db->query("SELECT `type_id`,`columnOne` FROM `settings` WHERE `type` = 'admin' AND `type_id` = '$from_id' LIMIT 1");
$admins_sql = $db->query("SELECT `type_id`,`columnOne` FROM `settings` WHERE `type` = 'admin'");
$admin_data = mysqli_fetch_assoc($admin_sql);
$admin = $admin_data['type_id']; 

#================================================== buttons ==================================================#
switch (mysqli_num_rows($admin_sql)) {
    case 1:
        $btn_dash = json_encode([
            'inline_keyboard' => [
            [['text' => "🎮 بزن بریم بازی..." , 'url' => "https://t.me/DasiseBazBot?startgroup=add"]],
            [['text' => "💰 خرید سکه" , 'callback_data' => "buy_coin"], ['text' => "👤 حساب کاربری" , 'callback_data' => "my_profile"]],
            [['text' => "📚 راهنمای ربات" , 'callback_data' => "botـguide"]]
            ], 'resize_keyboard' => true
        ]);
        $panel = json_encode([
            'keyboard' => [
                [['text' => "👤 امار ربات"]],
                [['text' => "➕ سریال جدید کد دلخواه"]],    
                [['text' => "📫 بخش ارسال پیام"], ['text' => "🗑 تنظیم حذف شدن"]],
                [['text' => "🔒 بخش قفل ها"], ['text' => "🧑🏻‍💻 بخش ادمین ها"]],
                [['text' => "📣 بخش تبلیغات"], ['text' => "⚙ تنظیمات سریال"]],

                [['text' => "🔙"]]
            ], 'resize_keyboard' => true
        ]);
        $back_panel = json_encode([
            'keyboard' => [
                [['text' => "برگشت 🔙"]]
            ], 'resize_keyboard' => true
        ]);
        break;
        
    default:
    if($type == "private"){
        $btn_dash = json_encode([
            'inline_keyboard' => [
            [['text' => "🎮 بزن بریم بازی..." , 'url' => "https://t.me/DasiseBazBot?startgroup=add"]],
            [['text' => "💰 خرید سکه" , 'callback_data' => "buy_coin"], ['text' => "👤 حساب کاربری" , 'callback_data' => "my_profile"]],
            [['text' => "📚 راهنمای ربات" , 'callback_data' => "botـguide"]]
            ], 'resize_keyboard' => true
        ]);
    }else{
        $btn_dash = json_encode([
            'inline_keyboard' => [
            [['text' => "👽 بازی نفوذی | VORP 🛸" , 'callback_data' => "newgame_VORP"]],
            [['text' => "📚 راهنمای ربات" , 'callback_data' => "botـguide"], ['text' => "🤖 پیوی ربات" , 'url' => "https://t.me/DasiseBazBot"]]
            ], 'resize_keyboard' => true
        ]);
    }
        break;
}
#=======================#
$btn_back = json_encode([
    'keyboard' => [
        [['text' => "🔙 بازگشت"]]
    ], 'resize_keyboard' => true
]);
#=======================#
$remove = json_encode([
    'remove_keyboard' => [], 'remove_keyboard' => true
]);
#======================= add channel  =======================#        

if (preg_match('/^\/lock_(.*)/', $text, $match)) {
    $random = $match[1];
    if ($type == "channel") {$lock_id = $channel_id; $lock_message_id = $channel_message_id;}
    elseif ($type == "group" or $type == "supergroup") {$lock_id = $gap_id; $lock_message_id = $message_id;}
    $new_lock_sql = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'lock' AND `type_id` = 'false'"));
    if ($random == $new_lock_sql['columnOne']) {
        
        if ($type == "channel" or $type == "group" or $type == "supergroup") {
            if (mysqli_num_rows($db->query("SELECT * FROM `settings` WHERE `type` = 'lock' AND `type_id` = '$lock_id'")) == 0) {
                $db->query("UPDATE `settings` SET `type_id`='$lock_id' WHERE `type` = 'lock' AND `type_id` = 'false' AND `columnOne` = '$random'");
                $lock_data = getChat($lock_id)->result;
                $lock_title = $lock_data->title;
                $lock_username = $lock_data->username ?: "ندارد";
                $lock_link = $lock_data->invite_link;
                $admins_sql = $db->query("SELECT * FROM `settings` WHERE `type` = 'admin'");
                while ($row = mysqli_fetch_assoc($admins_sql)){
                    sendMessage($row['type_id'], "✅ قفل با موفقیت اضافه شد. \n\n📑 مشخصات:\n❔ نوع قفل : {$type}\n✏️ نام : {$lock_title}\n👤 نام کاربری : {@$lock_username}\n🔗 لینک : {$lock_link}\n🆔 ایدی عددی قفل : {$lock_id}");
                }
                deleteMessage($lock_id, $lock_message_id);
            }
        } else {
            sendMessage($from_id, "❌ این دستور تنها در کانال یا گروه امکان پذیر است");
        }
    }
}
#======================= update database database =======================#
if (mysqli_num_rows($user_sql) == 0 & $type == "private") $db->query("INSERT INTO `user`(`from_id`, `name`) VALUES ('{$from_id}','{$first_name}')");
$db->query("UPDATE `user` SET `update_at` = '$time' WHERE `from_id` = '$from_id'"); 
if (!preg_match('/^upload_(.*)/', $step)  & $from_id != $admin) { 
    Spam($from_id);
}
#======================= join =======================#
if (preg_match('/^join_(.*)/', $data, $match)) {
    if (isJoin($from_id)) {
        deleteMessage($from_id, $message_id);
        $match[1];
        if ($match[1]) {
            send($from_id, null, $match[1], 'send');
        } else  sendMessage($chat_id, "👋 سلام به بازی دسیسه باز خوش اومدی 🧠\n\n⚔️ شما هم اکنون در تالار اصلی بازی قرار دارید و می تونید از اینجا بازی های مختلف رو به گروهتون ببرید و اونجا با دوستانتون بازی کنید.\n🔰 راهنما و شیوه انجام بازی ها در منو هر یک از این بازی ها قابل مشاهدست.\n\n🔻 از منوی زیر استفاده کنید.", 'none', $btn_dash);
    } else {
        answercallbackquery($callback_query_id, "❌ شما هنوز عضو کانال های ربات نیستید" , false);
        $lockSQL = $db->query("SELECT * FROM `settings` WHERE `type` = 'lock' AND `type_id` != 'false'");
        while ($row = mysqli_fetch_assoc($lockSQL)) {
            $lock = getChat($row['type_id']);
            $link = $row['columnTwo'] ?: $lock->result->invite_link;
            $title = $lock->result->title;
            if ($link) {
                if (getChatMember($row['type_id'], $from_id)->result->status == "left") {
                    if ($link) {
                        $button[] = [['text' => "$title", 'url' => "$link"]];
                    }
                } else continue;
            } else continue;
        }
        $button[] = [['text' => "عضو شدم ✅", 'callback_data' => "join_" . $match[1]]];
        $button = json_encode(['inline_keyboard' => $button]);
        editMessageText($from_id, $message_id, "❓ برای استفاده از ربات عضو کانال های ما شوید.\n\n💡 پس عضویت بر روی « عضو شدم » کلیک کنید", null, $button);
    }
    exit;
}

if ($data == "checkadmin") {
    if(getChatMember($chat_id , 8365499386)->result->status == "administrator"){
        editMessageText($chat_id, $message_id , "👋 سلام به بازی دسیسه باز خوش اومدی 🧠\n\n⚔️ شما هم اکنون در تالار اصلی بازی قرار دارید و می تونید از اینجا بازی های مختلف رو استارت و با دوستانتون بازی کنید. \n🔰 راهنما و شیوه انجام بازی ها در منو هر یک از این بازی ها قابل مشاهدست.\n\n🔻 از منوی زیر استفاده کنید.", null, $btn_dash);
    }else{
        answercallbackquery($callback_query_id, "❌ هنوز ادمین نیستم..." , false);
    }
}
#======================= var =======================#

@$game_sql = ($type == "private") ? $db->query("SELECT * FROM `games` WHERE `Game_id` = '{$user['Game_id']}' LIMIT 1") : $db->query("SELECT * FROM `games` WHERE `Game_id` = '{$chat_id}' LIMIT 1");
@$games = mysqli_fetch_assoc($game_sql);
@$creator = $games['creator'];
@$players = explode("," , $games['players']);
$words = json_decode(file_get_contents('words.json'), true);
$ingame = json_encode([
    'inline_keyboard' => [
    [['text' => "قوانین بازی" , 'url' => "https://t.me/DasiseBazBot?start=rule"]],
    [['text' => "پایان بازی" , 'callback_data' => "endgame"],['text' => "وضعیت من" , 'callback_data' => "my_info"]],
    ], 'resize_keyboard' => true
]);

$joingame = json_encode([
    'inline_keyboard' => [
    [['text' => "قوانین بازی" , 'url' => "https://t.me/DasiseBazBot?start=rule"]],
    [['text' => "پیوستن به بازی" , 'callback_data' => "joingame"],['text' => "انصراف از بازی" , 'callback_data' => "leftgame"]],
    [['text' => "شروع بازی" , 'callback_data' => "startgame"],['text' => "پایان بازی" , 'callback_data' => "endgame"]],
    ], 'resize_keyboard' => true
]);

#======================= start =======================#
if(isJoin($from_id)){
    if ($text == "/start" or $text == "/Start" or $text == "/start@DasiseBazBot" or $text == "/Start@DasiseBazBot" or $text == "🔙") {
        if($type == "group" or $type == "supergroup"){
            if(getChatMember($chat_id , 8365499386)->result->status == "administrator"){
                sendMessage($chat_id, "👋 سلام به بازی دسیسه باز خوش اومدی 🧠\n\n⚔️ شما هم اکنون در تالار اصلی بازی قرار دارید و می تونید از اینجا بازی های مختلف رو استارت و با دوستانتون بازی کنید. \n🔰 راهنما و شیوه انجام بازی ها در منو هر یک از این بازی ها قابل مشاهدست.\n\n🔻 از منوی زیر استفاده کنید.", 'none', $btn_dash, $message_id);
            }else{
                sendMessage($chat_id, "🔰 برای آغاز بازی ابتدا باید من رو توی گروه ادمین کنید و بعد روی دکمه «ادمین شدی ✅» کلیک کنید تا بریم سراغ بازی...", null, json_encode(['inline_keyboard' => [[['text' => "ادمین شدی ✅" , 'callback_data' => "checkadmin"]]], 'resize_keyboard' => true]), $message_id);
            }
        }else{
                sendMessage($chat_id, "👋 سلام به بازی دسیسه باز خوش اومدی 🧠\n\n⚔️ شما هم اکنون در تالار اصلی بازی قرار دارید و می تونید از اینجا بازی های مختلف رو به گروهتون ببرید و اونجا با دوستانتون بازی کنید.\n🔰 راهنما و شیوه انجام بازی ها در منو هر یک از این بازی ها قابل مشاهدست.\n\n🔻 از منوی زیر استفاده کنید.", 'none', $btn_dash, $message_id);
        }
    }
    elseif ($text == "🔙") {
        sendMessage($chat_id, "👋 سلام به بازی دسیسه باز خوش اومدی 🧠\n\n⚔️ شما هم اکنون در تالار اصلی بازی قرار دارید و می تونید از اینجا بازی های مختلف رو به گروهتون ببرید و اونجا با دوستانتون بازی کنید.\n🔰 راهنما و شیوه انجام بازی ها در منو هر یک از این بازی ها قابل مشاهدست.\n\n🔻 از منوی زیر استفاده کنید.", 'none', $btn_dash, $message_id);
        $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$from_id' LIMIT 1");
    }
    elseif ((($text == "/start@DasiseBazBot add" or $text == "/Start@DasiseBazBot add") || $text == "add") && ($type == "group" or $type == "supergroup")) {
        if(getChatMember($chat_id , 8365499386)->result->status == "administrator"){
            sendMessage($chat_id, "سلام رفقا 👋🤖\n👽 من دسیسه باز هستم رباتی که توش می‌تونید بازی های مختلف توی سبک پیدا کردن ایمپاستر رو تجربه کنید...\n\n🔰 من توی گروه ادمینم پس بدون مشکل با منوی زیر می‌تونید بازی رو شروع کنید...\n🤖@DasiseBazBot\n🆔 @DesiseBaz_Official" , null , $btn_dash);
        }else{
            sendMessage($chat_id, "سلام رفقا 👋🤖\n👽 من دسیسه باز هستم رباتی که توش می‌تونید بازی های مختلف توی سبک پیدا کردن ایمپاستر رو تجربه کنید...\n\n🔰 برای آغاز بازی ابتدا باید من رو توی گروه ادمین کنید و بعد روی دکمه «ادمین شدی ✅» کلیک کنید تا بریم سراغ بازی...\n🤖@DasiseBazBot\n🆔 @DesiseBaz_Official" , null , json_encode(['inline_keyboard' => [[['text' => "ادمین شدی ✅" , 'callback_data' => "checkadmin"]]], 'resize_keyboard' => true]));
        }
    }
    elseif (($text == "/start rule" || $text == "rule") && $type == "private") {
        sendMessage($chat_id, '⚖️ قوانین بازی "VORP" 
            بین بازیکن‌ها یه نفر نفوذی (IMPOSTER) هست که کلمه‌ی اصلی رو نمی‌دونه 😈
            بقیه افراد امن (SAFE) هستن و از اون کلمه باخبرن 🔑

            🎭 مرحله‌ی سرنخ
            همه باید یه سرنخ کوتاه بدن — جوری که به بقیه ثابت کنن امنن ولی کلمه لو نره!

            🗳 مرحله‌ی رأی‌گیری
            بعد از دیدن سرنخ‌ها، همه رأی می‌دن که کی نفوذیه.
            کسی که بیشترین رأی رو بیاره، افشا می‌شه!

            💀 افشای نفوذی
            اگه درست حدس زده باشید، نفوذی کارش به شانس آخر میرسه...
            اگه اشتباه کنید، همه‌ی SAFEها یه جون از دست می‌دن.

            🕵️‍♂️ شانس آخر نفوذی
            بعد از افشا، نفوذی باید حدس بزنه کلمه‌ی واقعی چی بوده!
            درست بگه؟ نجات پیدا می‌کنه 😎
            غلط بگه؟ یه جون ازش کم می‌شه 💔

            ❤️ سیستم جون‌ها
            همه با ۵ جون (HP) شروع می‌کنن.
            هرکی جونش تموم شه، از بازی حذف می‌شه.
            بازی تا آخرین نفس ادامه داره...');
    }

    #======================= Newgame VORP =======================#

    if ($data == "newgame_VORP") {
        if(mysqli_num_rows($db->query("SELECT * FROM `games` WHERE `Game_id` = $chat_id")) == 0){
            $db->query("INSERT INTO `games` (`Game_id`, `creator`, `players`) VALUES ('$chat_id', '$from_id', '')");
            editMessageText($chat_id, $message_id, "⚔ بازی VORP|نفوذی تشکیل شد.
    👽 یکی بین شما نفوذیه و نمیدونه شما راجب چی حرف مزنید، حالا باید بدون اینکه نفوذی بفهمه به بقیه بفهمونی که تو نفوذی نیستی... " , null , $joingame);
    }
        else{
            answercallbackquery($callback_query_id, "در این گروه یک بازی از قبل درحال اجراست..." , false);
        }
    }

    #======================= join game =======================#

    elseif($data == "joingame"){
        if(mysqli_num_rows($db->query("SELECT * FROM `games` WHERE `Game_id` = $chat_id")) == 0){      
            answercallbackquery($callback_query_id, "اول باید با /newgame بازی بسازی!" , false);
            exit;
        }

        if ($games['started'] >= 1) {
            answercallbackquery($callback_query_id,  "بازی شروع شده، دیگه نمیشه جوین شد." , false);
            exit;
        }

        if (!in_array($from_id, explode("," , $games['players']))){       

            $newplayer = ($games['players'] == "") ? $from_id :  $games['players'] . "," . $from_id;
            $db->query("UPDATE `games` SET `players` = '$newplayer' WHERE `Game_id` = '{$chat_id}' LIMIT 1");

            $db->query("UPDATE `user` SET  `Game_id` = '{$games['Game_id']}' , `hp` = 5 , `is_alive` = 1 , `clue` = '' , `vote` = '' WHERE `from_id` = '{$from_id}' LIMIT 1");

            @$game_sql = $db->query("SELECT * FROM `games` WHERE `Game_id` = '{$chat_id}' LIMIT 1");
            @$games = mysqli_fetch_assoc($game_sql);
            @$players = explode("," , $games['players']);
            $list = "";
            foreach($players as $pids){
                $list .= mysqli_fetch_assoc($db->query("SELECT * FROM `user` WHERE `from_id` = '{$pids}' LIMIT 1"))['name'] . "\n";
            }
            editMessageText($chat_id, $message_id,  "⚔ بازی VORP|نفوذی تشکیل شد.
    👽 یکی بین شما نفوذیه و نمیدونه شما راجب چی حرف مزنید، حالا باید بدون اینکه نفوذی بفهمه به بقیه بفهمونی که تو نفوذی نیستی... 

    🛸 لیست بازیکنان :
    $list
    با دستور /here میتونی بازی رو پایین تر ببری." , null , $joingame);
            answercallbackquery($callback_query_id,  "🟢 وارد بازی شدی، تا شروع بازی صبر کن..." , false);
        }else{     
            answercallbackquery($callback_query_id,  "❌ شما قبلا وارد بازی شده اید..." , false);
        }
    }

    #======================= Left Game =======================#

    elseif($data == "leftgame"){
            if($from_id == $creator){
            answercallbackquery($callback_query_id, "❗ تو سازنده ای، نمی تونی خارج بشی که..." , false);
            exit;
        }

        if(mysqli_num_rows($db->query("SELECT * FROM `games` WHERE `Game_id` = $chat_id")) == 0){      
            answercallbackquery($callback_query_id, "اول باید با /newgame بازی بسازی!" , false);
            exit;
        }

        if ($games['started'] >= 1) {
            answercallbackquery($callback_query_id,  "بازی شروع شده، دیگه نمیشه خارج شد." , false);
            exit;
        }

        if (in_array($from_id, explode("," , $games['players']))){   

            $playersArray = explode(",", $games['players']);
            $playersArray = array_filter($playersArray, function($id) use ($from_id) {
                return $id != $from_id;
            });
            $newPlayers = implode(",", $playersArray);

            $db->query("UPDATE `games` SET `players` = '$newPlayers' WHERE `Game_id` = '{$chat_id}' LIMIT 1");
            $db->query("UPDATE `user` SET  `Game_id` = NULL , `hp` = 5 , `is_alive` = 1 , `clue` = NULL , `vote` = NULL WHERE `from_id` = '{$from_id}' LIMIT 1");

            @$game_sql1 = $db->query("SELECT players FROM `games` WHERE `Game_id` = '{$chat_id}' LIMIT 1");
            @$games1 = mysqli_fetch_assoc($game_sql1);
            @$players1 = explode("," , $games1['players']);
            $list = "";
            foreach($players1 as $pids){
                $list .= mysqli_fetch_assoc($db->query("SELECT name FROM `user` WHERE `from_id` = '{$pids}' LIMIT 1"))['name'] . "\n";
            }
            editMessageText($chat_id, $message_id,  "⚔ بازی VORP|نفوذی تشکیل شد.
    👽 یکی بین شما نفوذیه و نمیدونه شما راجب چی حرف مزنید، حالا باید بدون اینکه نفوذی بفهمه به بقیه بفهمونی که تو نفوذی نیستی... 

    🛸 لیست بازیکنان :
    $list
    با دستور /here میتونی بازی رو پایین تر ببری." , null , $joingame);
            answercallbackquery($callback_query_id,  "❌ از بازی خارج شدی، به امید دیدار..." , false);
        }else{     
            answercallbackquery($callback_query_id,  "❗ شما توی این بازی نیستی..." , false);
        }
    }

    #======================= start game =======================#

    elseif($data == "startgame"){
        if($from_id != $creator){
            answercallbackquery($callback_query_id, "❌ شما سازنده بازی نیستید..." , false);
            exit;
        }

        if(count($players) < 2){
            answercallbackquery($callback_query_id, "🏁 بازی با حداقل 3 بازیکن استارت خواهد شد..." , false);
            exit;
        }

        $wordset = rand(0 , count($words));
        $category = $words[$wordset]['name'];
        $word = array_rand($words[$wordset]['words']);
        $vorp = $players[array_rand($players)];
        $wordlist = "";
        foreach($words[$wordset]['words'] as $i => $wogrd){
            $wordlist .= ($i + 1) . ". " . $wogrd . "\n";
        }

        $db->query("UPDATE `games` SET `vorp` = '$vorp' , `wordsetid` = '$wordset' , `word` = '$word' , `clue` = 0 , `votes` = 0 , `started` = 1 WHERE `Game_id` = '{$chat_id}' LIMIT 1");

        
        editMessageText($chat_id, $message_id, "🎮 شروع راند " . convertnum($games['started'] + 1) . "\n➖ موضوع : $category\n\n$wordlist" , null , $ingame);

        foreach ($players as $pid) {
            $db->query("UPDATE `user` SET `step` = 'clue' , `clue` = '' , `vote` = ''  WHERE `from_id` = '{$pid}' LIMIT 1");
            if ($pid == $vorp) {
                sendMessage($pid, "موضوع: $category\n$wordlist\n😈 تو ایمپاستری! کلمه رو نمی‌دونی.\nسرنخی که می خوای بدی رو ارسال کن." , null , json_encode([
                'force_reply' => true,
                'input_field_placeholder'=> "سرنخ بده، مواطب باش لو نری..."]));
            } else {
                sendMessage($pid, "موضوع: $category\n$wordlist\n🔑 کلمه‌ی مخفی: " . $words[$wordset]['words'][$word] . "\n✅ حالا با چند کلمه، کلمه مخفی رو توصیف کن، جوری که سرنخی که میدی کلمه رو فاش نکنه." , null , json_encode([
                'force_reply' => true,
                'input_field_placeholder'=> "سرنخ بده، مواظب باش تابلو نباشه..."]));
            }
        }
    }

        #======================= get clue =======================#

    if ($step == 'clue' && $type == "private") {

        $db->query("UPDATE `user` SET `clue` = '{$text}', `step` = 'none' WHERE `from_id` = '{$from_id}' LIMIT 1");
        $db->query("UPDATE `games` SET `clue` = `clue` + 1 WHERE `Game_id` = '{$user['Game_id']}' LIMIT 1");

        // @deleteMessage($reply_from_id, $reply_message_id);

        $link = exportChatInviteLink($user['Game_id']);
        sendMessage($from_id, "✅ سرنخت ثبت شد!\nصبر کن تا بقیه هم سرنخشون رو بفرستن...", null, json_encode([
            'inline_keyboard' => [
                [['text' => "🔙 برگشت به گروه", 'url' => "$link"]]
            ]
        ]));

        $game_sql = $db->query("SELECT * FROM `games` WHERE `Game_id` = '{$user['Game_id']}' LIMIT 1");
        $games = mysqli_fetch_assoc($game_sql);

        if ($games['clue'] >= count($players)) {

            $clueList = "";
            $clueMenu = [];

            foreach ($players as $pid) {
                $res = $db->query("SELECT from_id, name, clue FROM `user` WHERE `from_id` = '{$pid}' LIMIT 1");
                if ($res && $row = mysqli_fetch_assoc($res)) {
                    $clueList .= "➖➖➖➖➖➖➖➖➖➖➖➖\n" . "🧠 " . $row['name'] . ": " . $row['clue'] . "\n\n";
                    $clueMenu[] = [[
                        'text' => "🗳️ رای به " . $row['name'],
                        'callback_data' => "vote_" . $row['from_id']
                    ]];
                }

                $db->query("UPDATE `user` SET `step` = 'votting' WHERE `from_id` = '{$pid}' LIMIT 1");
            }

            $db->query("UPDATE `games` SET `clue` = 0 WHERE `Game_id` = '{$user['Game_id']}' LIMIT 1");

            sendMessage($user['Game_id'], "📝 سرنخ‌های بازیکنان:\n\n$clueList", null, json_encode([
                'inline_keyboard' => $clueMenu,
                'resize_keyboard' => true
            ]));
        }
    }

    #======================= votting =======================#

    if (preg_match('/^vote_(.*)/', $data, $match) && $step == "votting") {
        $id = $match[1];
        $game_id = $user['Game_id'];

        if($id == $from_id){
            answercallbackquery($callback_query_id, "❌ شما نمی‌توانید به خودتان رأی دهید.", false);
            exit;
        }

        if($user['vote'] == ''){$db->query("UPDATE `games` SET `votes` = `votes` + 1 WHERE `Game_id` = '{$user['Game_id']}' LIMIT 1");}
        $db->query("UPDATE `user` SET `vote` = '{$id}' WHERE `from_id` = '{$from_id}' LIMIT 1");
        answercallbackquery($callback_query_id, "✅ رأی شما ثبت شد.", false);

        $playersData = [];
        foreach ($players as $pid) {
            $res = $db->query("SELECT from_id, name, clue FROM `user` WHERE `from_id` = '{$pid}' LIMIT 1");
            if ($res && $row = mysqli_fetch_assoc($res)) {
                $playersData[$pid] = [
                    'name' => $row['name'],
                    'clue' => $row['clue'],
                    'votes' => []
                ];
            }
        }

        $res2 = $db->query("SELECT from_id, vote FROM `user` WHERE `Game_id` = '{$game_id}' AND `vote` <> ''");
        while ($row = mysqli_fetch_assoc($res2)) {
            $voter_id = $row['from_id'];
            $vote_to = $row['vote'];

            if(isset($playersData[$vote_to])){
                $playersData[$vote_to]['votes'][] = $playersData[$voter_id]['name'];
            }
        }

        $clueList = "";
        $cluemenu = [];

        foreach($playersData as $from_id => $player){
            $clueList .= "➖➖➖➖➖➖➖➖➖➖➖➖\n" . "🧠 " . $player['name'] . " : " . $player['clue'] . "\n";
            if(!empty($player['votes'])){
                $clueList .= "🗳️ رأی‌ها: " . implode(", ", $player['votes']);
            }
            $clueList .= "\n";
            $cluemenu[] = [[ 'text' => "رأی به " . $player['name'], 'callback_data' => 'vote_' . $from_id ]];
        }

        editMessageText($chat_id, $message_id, "📝 سرنخ‌های بازیکنان:\n\n$clueList", null, json_encode([
            'inline_keyboard' => $cluemenu,
            'resize_keyboard' => true
        ]));


        $votedCount = $db->query("SELECT COUNT(*) AS total FROM `user` WHERE `Game_id` = '{$game_id}' AND `vote` <> ''");
        $votedCount = mysqli_fetch_assoc($votedCount)['total'];
        if($votedCount >= count($players)){
            $maxVotes = 0;
            $winners = []; 

            foreach ($playersData as $pid => $player) {
                $voteCount = count($player['votes']);
                if ($voteCount > $maxVotes) {
                    $maxVotes = $voteCount;
                    $winners = [$pid];
                } elseif ($voteCount == $maxVotes) {
                    $winners[] = $pid; 
                }
            }

            $message = "🏆 نتایج رأی‌گیری:\n\n";
            foreach ($playersData as $player) {
                $message .= "🧠 " . $player['name'] . ": " . count($player['votes']) . " رأی\n";
            }

            if (count($winners) > 1) {
                $message .= "\n⚠️ رأی‌ها کافی نیست، فقط یک نفر می‌تواند ایمپاستر باشد.\nلطفاً دوباره رأی دهید.";
                $menu = [[['text' => "دست بعدی..." , 'callback_data' => "newround"]]];
            } else {
                $winnerId = $winners[0];
                if($winnerId == $games['vorp']){
                $message .= "\n🥇 ایمپاستر: " . $playersData[$winnerId]['name'] . "\n";

                $menu = [];
                $row = [];
                $count = 0;
                    foreach($words[$games['wordsetid']]['words'] as $i => $word){
                        $row[] = ['text' => $word, 'callback_data' => 'VPvote_' . $i];
                        $count++;
                        if ($count % 3 == 0) {
                            $menu[] = $row;
                            $row = [];
                        }
                    }
                }else{
                $message .= "ریدید...";
                foreach ($players as $pid) {
                    if ($pid != $games['vorp']) {
                        $db->query("UPDATE `user` SET `hp` = `hp` - 1 WHERE `from_id` = '{$pid}' LIMIT 1");
                    }
                }
                $menu = [[['text' => "دست بعدی..." , 'callback_data' => "newround"]]];
                }
            }

            editMessageText($chat_id, $message_id, $message, null, json_encode([
                'inline_keyboard' => $menu,
                'resize_keyboard' => true
            ]));
        }
    }

    if (preg_match('/^VPvote_(.*)/', $data, $match)) {
        $id = $match[1];

        if($from_id != $games['vorp']){
            answercallbackquery($callback_query_id, "❌ $id شما ایمپاستر نیستی...", false);
            exit;
        }

        if($games['word'] == $id){
            answercallbackquery($callback_query_id, "باریکلا", false);
            $message = "ایمپاستر درست حدس زد";
        }else{
            answercallbackquery($callback_query_id, "ریدی", false);
            $db->query("UPDATE `user` SET `hp` = `hp` - 1 WHERE `from_id` = '{$from_id}' LIMIT 1");
            $message = "ایمپاستر غلط حدس زد باریکلا به بقیه که تابلو نبودن...\nجون ایمداستر یکی کم شد.";
        }
        editMessageText($chat_id, $message_id, $message, null, json_encode([
                'inline_keyboard' => [[['text' => "دست بعدی..." , 'callback_data' => "newround"]]],
                'resize_keyboard' => true
            ]));
    }

    if ($data == "newround") {
        if($from_id != $creator){
            answercallbackquery($callback_query_id, "❌ شما سازنده بازی نیستید..." , false);
            exit;
        }

        $id = $match[1];

        $wordset = rand(0 , count($words));
        $category = $words[$wordset]['name'];
        $word = array_rand($words[$wordset]['words']);
        $vorp = $players[array_rand($players)];
        $wordlist = "";
        foreach($words[$wordset]['words'] as $i => $wogrd){
            $wordlist .= ($i + 1) . ". " . $wogrd . "\n";
        }

        $db->query("UPDATE `games` SET `vorp` = '$vorp' , `wordsetid` = '$wordset' , `word` = '$word' , `clue` = 0 , `votes` = 0 , `started` = `started` + 1 WHERE `Game_id` = '{$chat_id}' LIMIT 1");

        
        editMessageText($chat_id, $message_id, "🎮 شروع راند " . convertnum($games['started'] + 1) ."\n➖ موضوع : $category\n\n$wordlist" , null , $ingame);

        foreach ($players as $pid) {
            $db->query("UPDATE `user` SET `step` = 'clue' , `clue` = '' , `vote` = ''  WHERE `from_id` = '{$pid}' LIMIT 1");
            if ($pid == $vorp) {
                sendMessage($pid, "موضوع: $category\n$wordlist\n😈 تو ایمپاستری! کلمه رو نمی‌دونی.\nسرنخی که می خوای بدی رو ارسال کن." , null , json_encode([
                'force_reply' => true,
                'input_field_placeholder'=> "سرنخ بده، مواطب باش لو نری..."]));
            } else {
                sendMessage($pid, "موضوع: $category\n$wordlist\n🔑 کلمه‌ی مخفی: " . $words[$wordset]['words'][$word] . "\n✅ حالا با چند کلمه، کلمه مخفی رو توصیف کن، جوری که سرنخی که میدی کلمه رو فاش نکنه." , null , json_encode([
                'force_reply' => true,
                'input_field_placeholder'=> "سرنخ بده، مواظب باش تابلو نباشه..."]));
            }
        }
    }

    #======================= end game =======================#

    elseif($data == "endgame"){
        if($from_id != $creator){
            answercallbackquery($callback_query_id, "❌ شما سازنده بازی نیستید..." , false);
            exit;
        }
        
        foreach ($players as $pid) {
            $db->query("UPDATE `user` SET `Game_id` = NULL , hp = 5 , is_alive = 1 , clue = '' , vote = '' WHERE `from_id` = '{$pid}' LIMIT 1");
        }
        $db->query("DELETE FROM `games` WHERE `Game_id` = '{$chat_id}'");
        editMessageText($chat_id, $message_id, "بازی تمام شد.");
    }

    #======================= end game =======================#

    elseif($data == "my_info"){
        @$game_sql2 = $db->query("SELECT hp , is_alive FROM `user` WHERE `from_id` = '{$from_id}' and `Game_id` = '{$chat_id}' LIMIT 1");
        @$hp = mysqli_fetch_assoc($game_sql2)['hp'];
        @$alive = mysqli_fetch_assoc($game_sql2)['is_alive'];
        $live = ($alive == 1)?"🪦 تو مردی...":"🪦 هنوز زنده ای...";
        answercallbackquery($callback_query_id, "$live\n❤️ جونت : $hp / 5\n🆔 آیدی بازی : $chat_id" , true);
    }

    #======================= end game =======================#

    elseif ($data == "my_profile") {
        $btn_profile = json_encode(['inline_keyboard' => [[['text' => "❌ خروج", 'callback_data' => "exit"]]]]);
        if ($profile) {
            MBot('SendPhoto', [
                'chat_id' => $from_id,
                'photo' => $profile,
                'caption' => "💭 حساب کاربری شما در ربات ما :\n\n👤 نام کانت شما : <code>$first_name</code>\n🌟 یوزنیم اکانت شما : <code>$username</code>\n🆔 ایدی عددی شما : <code>$from_id</code>\n\n🤖 @$usernamebot",
                'reply_markup' => $btn_profile,
                'parse_mode' => "html",
                'reply_to_message_id' => $message_id
            ]);
        } else sendMessage($from_id, "💭 حساب کاربری شما در ربات ما :\n\n👤 نام کانت شما : <code>$first_name</code>\n🌟 یوزنیم اکانت شما : <code>$username</code>\n\n🤖 @$usernamebot", "html", $btn_profile, $message_id);
    }

    elseif ($data == "exit") {
        deleteMessage($from_id , $message_id);
    };

    #======================= back home =======================#
    if ($text == '🔙 بازگشت') {
        sendMessage($from_id, "🌼 به منوی اصلی ربات برگشتیم \n\n🎉 برای استفاده از ربات از دکمه های زیر استفاده کنید", 'markdown', $btn_home, $message_id);
        $db->query("UPDATE `user` SET `step` = 'none', `getFile` = '' WHERE `from_id` = '$from_id' LIMIT 1");
        exit(false);
    }
    if ($text == '/panel' or $text == '👤 مدیریت') {
            sendMessage($admin, "👤 به منوی مدیریت ربات خود خوش امدید", "markdown", $panel, $message_id);
            $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$admin'");
        }
    #==============================================# panel #==============================================#
    if (mysqli_num_rows($admin_sql) > 0) {
        $admin_data = mysqli_fetch_assoc($admin_sql);
        $admin = $admin_data['type_id'];

        $set_ads_btn = json_encode(['inline_keyboard' => [
            [['text' => "📝 کپشن فایل ها", 'callback_data' => "show_caption"]],
            [['text' => "👀 لینک سین اجباری", 'callback_data' => "show_seenLink"]],
            [['text' => "✉️ ارسال تبلیغ", 'callback_data' => "show_ads"]],
            [['text' => "🔙 بازگشت", 'callback_data' => "panel"]]
        ]]);

        #======================= panel =======================#
        if ($text == '/panel' or $text == '👤 مدیریت') {
            sendMessage($admin, "👤 به منوی مدیریت ربات خود خوش امدید", "markdown", $panel, $message_id);
            $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$admin'");
        }
        #======================= back =======================#
        elseif ($text == 'برگشت 🔙' or $data == "panel") {
            sendMessage($admin, "▪️ به منوی مدیریت بازگشتید :", "markdown", $panel, $message_id);
            if ($data) deleteMessage($from_id, $message_id);
            $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$admin'");
        }
        #======================= status =======================#
        elseif ($text == '👤 امار ربات') {
            $countUsers = number_format(mysqli_num_rows($db->query("SELECT * FROM `user`")));
            $countFiles = number_format(mysqli_num_rows($db->query("SELECT * FROM `file`")));
            $countAdmins = number_format(mysqli_num_rows($db->query("SELECT * FROM `settings` WHERE `type` = 'admin'")));
            $countChannels = number_format(mysqli_num_rows($db->query("SELECT * FROM `settings` WHERE `type` = 'lock' AND `type_id` != 'false'")));
            $countOnlinesNow = number_format(mysqli_num_rows($db->query("SELECT * FROM `user` WHERE `update_at` > $time - 60")) ?: 0);
            $countOnlinesClock = number_format(mysqli_num_rows($db->query("SELECT * FROM `user` WHERE `update_at` > $time - 3600")) ?: 0);
            $countOnlinesDay = number_format(mysqli_num_rows($db->query("SELECT * FROM `user` WHERE `update_at` > $time - 86400")) ?: 0);
            $countOnlinesWeek = number_format(mysqli_num_rows($db->query("SELECT * FROM `user` WHERE `update_at` > $time - 604800")) ?: 0);
            $countOnlinesMonth = number_format(mysqli_num_rows($db->query("SELECT * FROM `user` WHERE `update_at` > $time - 2419200")) ?: 0);
            $time = date('h:i:s');
            $date = date('Y/m/d');
            sendMessage($from_id, "🤖 امار شما در ساعت `$time` و تاریخ `$date` به این صورت میباشد \n\n👥 تعداد اعضا : `$countUsers`\n👀 تعداد کاربران آنلاین : `$countOnlinesNow`\n🕒 تعداد کاربران ساعت گذشته : `$countOnlinesClock`\n☪️ تعداد کاربران 24 ساعت گذشته : `$countOnlinesDay`\n7️⃣ تعداد کاربران هفته گذشته : `$countOnlinesWeek`\n🌛 تعداد کاربران ماه گذشته : `$countOnlinesMonth`\n🗂 تعداد فایل ها : `$countFiles`\n👨🏻‍💻 تعداد ادمین ها : `$countAdmins`\n📢 تعداد کانال ها :`$countChannels`", "markdown", $panel, $message_id);
        }
        #======================= send & for manage =======================#
        elseif ($text == "📫 بخش ارسال پیام") {
            sendMessage($from_id, "به بخش ( 📫 بخش ارسال پیام ) خوش امدید لطفا با استفاده از دکمه های زیر ادامه دهید.", "markdown", json_encode([
                'keyboard' => [
                    [['text' => "📪 ارسال به همه"], ['text' => "📪 فوروارد به همه"]],
                    [['text' => "برگشت 🔙"]],
                ], 'resize_keyboard' => true
            ]), $message_id);
        }
        #======================= send all =======================#
        elseif ($text == '📪 ارسال به همه') {
            sendMessage($from_id, "▪️ لطفا پیام خود را ارسال کنید :\nمیتوانید در قالب html ارسال کنید", "markdown", $back_panel, $message_id);
            $db->query("UPDATE `user` SET `step` = 'sendAll' WHERE `from_id` = '$admin'");
        }
        #=======================#
        elseif ($step == 'sendAll') {
            $text = urlencode($text);
            sendMessage($from_id, "✔️ پیام شما با موفقیت برای ارسال همگانی تنظیم شد", "markdown", $panel, $message_id);
            $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$admin'");
            $db->query("UPDATE `send` SET `step` = 'send', `text` = '$text', `from` = '$admin', `user` = '0'  LIMIT 1");
        }
        #======================= for all =======================#
        elseif ($text == '📪 فوروارد به همه') {
            sendMessage($from_id, "▪️ لطفا پیام خود را ارسال کنید :", "markdown", $back_panel, $message_id);
            $db->query("UPDATE `user` SET `step` = 'forAll' WHERE `from_id` = '$admin'");
        }
        #=======================#
        elseif ($step == 'forAll') {
            sendMessage($from_id, "✔️ پیام شما با موفقیت برای ارسال همگانی تنظیم شد", "markdown", $panel, $message_id);
            $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$admin'");
            $db->query("UPDATE `send` SET `step` = 'for', `text` = '$message_id', `from` = '$admin', `user` = '0' LIMIT 1");
        }
        #======================= lock manage =======================#
        elseif ($text == '🔒 بخش قفل ها' or $data == "manage_locks") {
            $lockSQL = $db->query("SELECT * FROM `settings` WHERE `type` = 'lock' AND `type_id` != 'false'");
            if (mysqli_num_rows($lockSQL) > 0) {
                $lockText = "☑️ به بخش (🔒 بخش قفل ها) خوش امدید\n\n🚦 راهنما :\n1 - 👁 برای مشاهده ی هر کدام روی اسم ان بزنید.\n2 - برای حذف هر کدام روی دکمه ی ( 🗑 ) بزنید\n3 - 🔗 برای تعییر لینک روی دکمه ی ( ⚙️ ) بزنید \n4 - برای افزودن قفل روی دکمه ی ( ➕ افزودن قفل ) بزنید";
                $button[] = [['text' => '🗝 نام قفل', 'callback_data' => 'none'], ['text' => '⚙️ تغییر لینک', 'callback_data' => 'none'], ['text' => '🗑 حذف', 'callback_data' => 'none']];
                while ($row = mysqli_fetch_assoc($lockSQL)) {
                    $lock = getChat($row['type_id'])->result;
                    $name = $lock->title;
                    $link = $row['columnTwo'] ?: $lock->invite_link;
                    if (!$link) {
                        $name = 'دسترسی ندارد';
                        $link = 'https://t.me/username';
                    }
                    $button[] = [['text' => "$name", 'url' => "$link"], ['text' => '⚙️', 'callback_data' => "change_lock_{$row['type_id']}"], ['text' => '🗑', 'callback_data' => "remove_lock_{$row['type_id']}"]];
                }
            } else $lockText = '❌ شما قفلی برای حذف و مشاهده ندارید لطفا از طریق دکمه ی ( ➕ افزودن قفل ) اضافه کنید.';
            $button[] = [['text' => '➕ افزودن قفل', 'callback_data' => 'addLock'], ['text' => '(🔙) برگشت', 'callback_data' => 'panel']];
            if ($data) editMessageText($from_id, $message_id, $lockText, null, json_encode(['inline_keyboard' => $button]));
            else sendMessage($from_id, $lockText, null, json_encode(['inline_keyboard' => $button]), $message_id);
        }
        #=======================#
        elseif ($data == 'addLock') {
            $random = random();
            editMessageText($from_id, $message_id, "برای افزودن قفل(کانال یا گروه) طبق مراحل زیر پیش بروید👇\n1️⃣ ربات را در (کانال یا گروه) مورد نظر ادمین کنید.\n2️⃣ دستور زیر را کپی و در (کانال یا گروه) ارسال کنید.\n<code>/lock_$random</code>\n☑️ اگر پیام شما حذف شد به معنای اضافه شدن کانال شما است.", "html", json_encode(['inline_keyboard' => [
                [['text' => "🔙 بازگشت", 'callback_data' => "manage_locks"]]
            ]]));
            $db->query("DELETE FROM `settings` WHERE `type_id` = 'false'");
            $db->query("INSERT INTO `settings` (`type`, `type_id`, `columnOne`, `columnTwo`) VALUES ('lock', 'false', '$random', '')");
        }
        #======================= remove lock =======================#
        elseif (preg_match('/^remove_lock_(.*)/', $data, $match)) {
            answercallbackquery($callback_query_id, "✅ با موفقیت حذف شد");
        
            $db->query("DELETE FROM `settings` WHERE `type` = 'lock' AND `type_id` = '{$match[1]}'");
            $lockSQL = $db->query("SELECT * FROM `settings` WHERE `type` = 'lock'");
            if (mysqli_num_rows($lockSQL) > 0) {
                $locksText = "☑️ به بخش (🔒 بخش قفل ها) خوش امدید\n\n🚦 راهنما :\n1 - 👁 برای مشاهده ی هر کدام روی اسم ان بزنید.\n2 - برای حذف هر کدام روی دکمه ی ( 🗑 ) بزنید\n3 - 🔗 برای تعییر لینک روی دکمه ی ( ⚙️ ) بزنید \n4 - برای افزودن قفل روی دکمه ی ( ➕ افزودن قفل ) بزنید";
                $button[] = [['text' => '🗝 نام قفل', 'callback_data' => 'none'], ['text' => '⚙️ تغییر لینک', 'callback_data' => 'none'], ['text' => '🗑 حذف', 'callback_data' => 'none']];
                while ($row = mysqli_fetch_assoc($lockSQL)) {
                    $lock = getChat($row['type_id'])->result;
                    $name = $lock->title;
                    $link = $row['columnTwo'] ?: $lock->invite_link;
                    if (!$link) {
                        $name = 'دسترسی ندارد';
                        $link = 'https://t.me/username';
                    }
                    $button[] = [['text' => "$name", 'url' => "$link"], ['text' => '⚙️', 'callback_data' => "change_lock_{$row['type_id']}"], ['text' => '🗑', 'callback_data' => "remove_lock_{$row['type_id']}"]];
                }
            } else $locksText = '❌ شما قفلی برای حذف و مشاهده ندارید لطفا از طریق دکمه ی ( ➕ افزودن قفل ) اضافه کنید.';
            $button[] = [['text' => '➕ افزودن قفل', 'callback_data' => 'addLock'], ['text' => '(🔙) برگشت', 'callback_data' => 'panel']];
            editMessageText($from_id, $message_id, $locksText, null, json_encode(['inline_keyboard' => $button]));
            $owner = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'admin' AND `columnOne` = 'main'"))['type_id'];
            if ($admin_data['columnOne'] != 'main') sendMessage($owner, "❌ قفل با موفقیت حذف شد. \n\n📃 مشخصات:\n🆔 ایدی عددی قفل : {$id}\n🔗 لینک : {$link}\n📣 نام : {$name}\n🧑🏻‍💻 توسط ادمین : $first_name");
        }
        #=======================#
        elseif (preg_match('/^change_lock_(.*)/', $data, $match)) {
            $lockD = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'lock' AND `type_id` = '{$match[1]}'"));
            $lock = getChat($match[1])->result;
            $name = $lock->title;
            $link = $lockD['columnTwo'] ?: $lock->invite_link;
            sendMessage($from_id, "☑️ برای تنظیم لینک جدید برای این قفل ( $name ) لطفا لینک جدید را ارسال کنید\n🔗 لینک فعلی : $link\n\n⚠️ توجه داشته باشید که باید با  https://t.me  شروع شود", 'html', json_encode([
                'keyboard' => [
                    [['text' => "جایگزینی لینک عمومی ربات در قفل ✔️"]],
                    [['text' => "برگشت 🔙"]]
                ], 'resize_keyboard' => true
            ]), $message_id);
            $db->query("UPDATE `user` SET `step` = 'change_lock_{$match[1]}' WHERE `from_id` = '$from_id'");
        }
        #=======================#
        elseif (preg_match('/^change_lock_(.*)/', $step, $match)) {
            if ($text == "جایگزینی لینک عمومی ربات در قفل ✔️") {
                sendMessage($from_id, "✅ با موفقیت با لینک اصلی جایگزین شد .", null, $panel, $message_id);
                $db->query("UPDATE `settings` SET `columnTwo` = '' WHERE `type` = 'lock' AND `type_id` = '{$match[1]}'");
                $db->query("UPDATE `user` SET `step` = 'change_lock_{$match[1]}' WHERE `from_id` = '$from_id'");
            }
            elseif (preg_match('/^https:\/\/t.me\/(.*)/', $text)) {
                sendMessage($from_id, "✅ با موفقیت لینک جایگزین شد .", null, $panel, $message_id);
                $db->query("UPDATE `settings` SET `columnTwo` = '{$text}' WHERE `type` = 'lock' AND `type_id` = '{$match[1]}'");
                $db->query("UPDATE `user` SET `step` = 'change_lock_{$match[1]}' WHERE `from_id` = '$from_id'");
            } else sendMessage($from_id, "⚠️ توجه داشته باشید که باید با https://t.me/ شروع شود\nلطفا دوباره ارسال کنید", null, $back_panel, $message_id);
        }

        #======================= admin manage =======================#
        elseif ($text == '🧑🏻‍💻 بخش ادمین ها') {
            if ($admin_data['columnOne'] == 'main') {
                $adminsSQL = $db->query("SELECT * FROM `settings` WHERE `type` = 'admin' AND `columnOne` != 'main'");
                if (mysqli_num_rows($adminsSQL) > 0) {
                    $adminsText = "☑️ به بخش (🧑🏻‍💻 بخش ادمین ها) خوش امدید\n\n🚦 راهنما :\n1 - 👁 برای مشاهده ی هر کدام روی اسم ان ادمین بزنید.\n2 - برای حذف هر کدام روی دکمه ی ( 🗑 ) بزنید\n3 - برای افزودن ادمین روی دکمه ی ( ➕ افزودن ادمین ) بزنید";
                    $button[] = [['text' => '🧑🏻‍💻 نام ادمین', 'callback_data' => 'none'], ['text' => '🗑 حذف', 'callback_data' => 'none']];
                    while ($row = mysqli_fetch_assoc($adminsSQL)) {
                        $name = getChat($row['type_id'])->result->first_name;
                        if (!$name) $name = 'یافت نشد';
                        $button[] = [['text' => "$name", 'url' => "tg://openmessage?user_id={$row['type_id']}"], ['text' => '🗑', 'callback_data' => "remove_ad_{$row['type_id']}"]];
                    }
                } else $adminsText = '❌ شما ادمینی برای حذف و مشاهده ندارید لطفا از طریق دکمه ی ( ➕ افزودن ادمین ) اضافه کنید.';
                $button[] = [['text' => '➕ افزودن ادمین', 'callback_data' => 'addAdmin'], ['text' => '🔙 بازگشت', 'callback_data' => 'panel']];
                sendMessage($from_id, $adminsText, null, json_encode(['inline_keyboard' => $button]), $message_id);
            } else sendMessage($from_id, '❌ شما دسترسی به این بخش ندارید.', null, $panel, $message_id);
        }
        #=======================#
        elseif ($data == 'addAdmin') {
            sendMessage($from_id, "☑️ لطفا ایدی عددی کاربر را وارد کنید.", null, $back_panel, $message_id);
            deleteMessage($from_id, $message_id);
            $db->query("UPDATE `user` SET `step` = 'addAdmin' WHERE `from_id` = '$from_id'");
        }
        #=======================#
        elseif ($step == 'addAdmin') {
            $userP = mysqli_fetch_assoc($db->query("SELECT * FROM `user` WHERE `from_id` = '$text'"));
            if ($userP) {
                $name = getChat($userP['from_id'])->result->first_name;
                if (mysqli_num_rows($db->query("SELECT * FROM `settings` WHERE `type_id` = '{$userP['from_id']}' AND `type` = 'admin'")) == 0) {
                    sendMessage($from_id, "✅ با موفقیت به ادمین ها اضافه شد.\n\n👤 نام کاربر : $name\n🆔 ایدی عددی کاربر : {$userP['from_id']}", null, $panel, $message_id);
                    sendMessage($userP['from_id'], "✅ شما با موفقیت به ادمین های ربات اضافه شدید لطفا ربات رو استارت کنید.\n/start");
                    $db->query("INSERT INTO `settings` (`type`, `type_id`, `columnOne`) VALUES ('admin', '$text', 'admin')");
                    $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$from_id'");
                } else sendMessage($from_id, "❌ کاربر از قبل ادمین ربات است. لطفا ایدی دیگری بفرستید", null, $back_panel, $message_id);
            } else sendMessage($from_id, "❌ کاربر ربات را استارت نکرده است. لطفا ایدی دیگری بفرستید", null, $back_panel, $message_id);
        }
        #=======================#
        elseif (preg_match('/^remove_ad_(.*)/', $data, $match)) {
            answercallbackquery($callback_query_id, "✅ با موفقیت حذف شد");
            sendMessage($match[1], "❌ شما از لیست ادمین ها حذف شدید لطفا استارت کنید\n/start");
            $db->query("DELETE FROM `settings` WHERE `type` = 'admin' AND `type_id` = '{$match[1]}'");
            $adminsSQL = $db->query("SELECT * FROM `settings` WHERE `type` = 'admin' AND `columnOne` != 'main'");
            if (mysqli_num_rows($adminsSQL) > 0) {
                $adminsText = "☑️ به بخش (🧑🏻‍💻 بخش ادمین ها) خوش امدید\n\n🚦 راهنما :\n1 - 👁 برای مشاهده ی هر کدام روی اسم ان ادمین بزنید.\n2 - برای حذف هر کدام روی دکمه ی ( 🗑 ) بزنید\n3 - برای افزودن ادمین روی دکمه ی ( ➕ افزودن ادمین ) بزنید";
                $button[] = [['text' => '🧑🏻‍💻 نام ادمین', 'callback_data' => 'none'], ['text' => '🗑 حذف', 'callback_data' => 'none']];
                while ($row = mysqli_fetch_assoc($adminsSQL)) {
                    $name = getChat($row['type_id'])->result->first_name;
                    if (!$name) $name = 'یافت نشد';
                    $button[] = [['text' => "$name", 'url' => "tg://openmessage?user_id={$row['type_id']}"], ['text' => '🗑', 'callback_data' => "remove_ad_{$row['type_id']}"]];
                }
            } else $adminsText = '❌ شما ادمینی برای حذف و مشاهده ندارید لطفا از طریق دکمه ی ( ➕ افزودن ادمین ) اضافه کنید.';
            $button[] = [['text' => '➕ افزودن ادمین', 'callback_data' => 'addAdmin'], ['text' => '🔙 بازگشت', 'callback_data' => 'panel']];
            editMessageText($from_id, $message_id, $adminsText, null, json_encode(['inline_keyboard' => $button]));
        }

        #======================= manage ads =======================# 
        elseif ($text == "📣 بخش تبلیغات" or $data == "manage_ads") {
            $caption_sql = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['type_id'];
            $seen_link = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'seen_link'"))['type_id'];
            $send_ads = [mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'ads'"))['type_id'], mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'ads'"))['columnOne']];
            sendMessage($from_id, "☑️ به بخش (📣 بخش تبلیغات) خوش امدید\n\n🚦 راهنما :\n1 - 👁 برای مشاهده و تنظیم و حذف هر کدام روی اسم ان آیتم بزنید.", "html", $set_ads_btn, $message_id);
            if ($data) deleteMessage($from_id, $message_id);
        }

        #==============================================#
        elseif ($data == "show_caption") {
            $caption_sql = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnOne'] ?: "کپشن تنظیم نشده است...";
            $caption_set = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnTwo'];
            if ($caption_set == "AllFiles") {$All = "✅"; $noCaption = "";}
            elseif ($caption_set == "noAllFiles") {$All = ""; $noCaption = "✅";}
            editMessageText($from_id, $message_id, "متن کپشن : \n\n <code>$caption_sql</code> \n\n برای تنظیم روی دکمه ( ⚙️ تنظیم کپشن ) ، برای حذف روی دکمه ( 🗑 حذف کپشن ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                [['text' => "همه ی اپلود شده ها $All", 'callback_data' => "set_allCaption"], ['text' => "اپلود شده های بدون کپشن $noCaption", 'callback_data' => "set_noAllCaption"]],
                [['text' => "⚙️ تنظیم کپشن", 'callback_data' => "set_caption"], ['text' => "🗑 حذف کپشن", 'callback_data' => "del_caption"]],
                [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                ]]));
        }

        #=======================#
        elseif ($data == "show_seenLink") {
            $seen_link = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'seen_link'"))['type_id'] ?: "لینک تنظیم نشده است...";
            
            editMessageText($from_id, $message_id, "لینک سین اجباری : \n\n $seen_link \n\n برای تنظیم روی دکمه ( ⚙️ تنظیم لینک ) ، برای حذف روی دکمه ( 🗑 حذف سین اجباری ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                [['text' => "⚙️ تنظیم لینک", 'callback_data' => "set_seenLink"], ['text' => "🗑 حذف سین اجباری", 'callback_data' => "del_seenLink"]],
                [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                ]]));
            
        }

        #=======================#
        elseif ($data == "show_ads") {
            $ads = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'ads'"));
            deleteMessage($from_id, $message_id);
            if ($ads['type_id']) $messageId = ForwardMessage($from_id, $ads['columnOne'], $ads['type_id'])->result->message_id;
            else $messageId = sendMessage($from_id, "`تبلیغی تنظیم نشده است.`", "markdown")->result->message_id;
                
            sendMessage($from_id, " تبلیغ فعلی 👆👆👆 \n\n  برای تنظیم روی دکمه ( ⚙️ تنظیم تبلیغ ) ، برای حذف روی دکمه ( 🗑 حذف تبلیغ ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                [['text' => "⚙️ تنظیم تبلیغ", 'callback_data' => "set_ads"], ['text' => "🗑 حذف تبلیغ", 'callback_data' => "del_ads"]],
                [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                ]]), $messageId); 

        }
        #==============================================#
        elseif ($data == "del_caption") {
            $caption_sql = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnOne'];
            if ($caption_sql) {
                $db->query("UPDATE `settings` SET `columnOne` = '' WHERE `type` = 'caption'");
                answercallbackquery($callback_query_id, "❌ کپشن با موفقیت حذف شد.");

                $caption_sql = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnOne'] ?: "کپشن تنظیم نشده است...";
                $caption_set = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnTwo'];
                if ($caption_set == "AllFiles") {$All = "✅"; $noCaption = "";}
                elseif ($caption_set == "noAllFiles") {$All = ""; $noCaption = "✅";}

                editMessageText($from_id, $message_id, "متن کپشن : \n\n <code>$caption_sql</code> \n\n برای تنظیم روی دکمه ( ⚙️ تنظیم کپشن ) ، برای حذف روی دکمه ( 🗑 حذف کپشن ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                    [['text' => "همه ی اپلود شده ها $All", 'callback_data' => "manage_ads"], ['text' => "اپلود شده های بدون کپشن $noCaption", 'callback_data' => "set_caption"]],
                    [['text' => "⚙️ تنظیم کپشن", 'callback_data' => "set_caption"], ['text' => "🗑 حذف کپشن", 'callback_data' => "del_caption"]],
                    [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                ]]));
            } else  answercallbackquery($callback_query_id, "❌ کپشن تنظیم نشده است");
        }

        #=======================#
        elseif ($data == "del_seenLink") {
            $seen_link = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'seen_link'"))['type_id'];
            if ($seen_link) {
                $db->query("UPDATE `settings` SET `type_id` = '' WHERE `type` = 'seen_link'");
                answercallbackquery($callback_query_id, "❌ سین اجباری با موفقیت حذف شد.");

                $seen_link = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'seen_link'"))['type_id'] ?: "لینک تنظیم نشده است...";
            
                editMessageText($from_id, $message_id, "لینک سین اجباری : \n\n $seen_link \n\n برای تنظیم روی دکمه ( ⚙️ تنظیم لینک ) ، برای حذف روی دکمه ( 🗑 حذف سین اجباری ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                    [['text' => "⚙️ تنظیم لینک", 'callback_data' => "set_seenLink"], ['text' => "🗑 حذف سین اجباری", 'callback_data' => "del_seenLink"]],
                    [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                    ]]));
                } else  answercallbackquery($callback_query_id, "❌ لینک سین اجباری تنظیم نشده است");
        }

        #=======================#
        elseif ($data == "del_ads") {
            $ads = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'ads'"));
            if ($ads['type_id']) {
                $db->query("UPDATE `settings` SET `type_id` = '', `columnOne` = '' WHERE `type` = 'ads'");
                answercallbackquery($callback_query_id, "❌ ارسال تبلیغ با موفقیت حذف شد.");  
                deleteMessage($reply_from_id, $reply_message_id);

                editMessageText($from_id, $message_id, " ❌ تبلیغ تنظیم نشده است...  \n\n  برای تنظیم روی دکمه ( ⚙️ تنظیم تبلیغ ) ، برای حذف روی دکمه ( 🗑 حذف تبلیغ ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                    [['text' => "⚙️ تنظیم تبلیغ", 'callback_data' => "set_ads"], ['text' => "🗑 حذف تبلیغ", 'callback_data' => "del_ads"]],
                    [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                    ]])); 
                
            } else answercallbackquery($callback_query_id, "❌ ارسال تبلیغ تنظیم نشده است");
        }
        #=======================#
        elseif ($data == "set_caption") {
            $caption_sql = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnOne'] ?: "کپشنی ثبت نشده است ...";

            deleteMessage($from_id, $message_id);
            sendMessage($from_id, "کپشن قبلی : \n\n <code>$caption_sql</code> \n\n▪️ لطفا کپشن خود را ارسال کنید :\n( تنها متن میتوانید ارسال کنید ; متن میتواند در قالب html نیز باشد )", "html", $back_panel, $messageId); 
            $db->query("UPDATE `user` SET `step` = 'set_caption' WHERE `from_id` = '$from_id'");
        }
        #=======================#
        elseif ($data == "set_seenLink") {
            $seen_link = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'seen_link'"))['type_id'] ?: "لینک تنظیم نشده است...";
            deleteMessage($from_id, $message_id);
            sendMessage($from_id, " لینک قبلی : \n\n $seen_link \n\n▪️ لطفا لینک خود را ارسال کنید :\n( تنها لینک دارای <code>https://t.me</code>  میتوانید ارسال کنید )", "html", $back_panel);
            $db->query("UPDATE `user` SET `step` = 'set_seenLink' WHERE `from_id` = '$from_id'");
        }
        #=======================#
        elseif ($data == "set_ads") {
            $ads = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'ads'"));

            deleteMessage($from_id, $message_id);
            $messageId = ForwardMessage($from_id, $ads['columnOne'], $ads['type_id'])->result->message_id;
            
            sendMessage($from_id, "👆 تبلیغ قبلی \n\n▪️ لطفا تبلیغ خود را ارسال یا فوروارد کنید :\nمیتوانید در قالب html ارسال کنید\n\nدر تایپ های : \nعکس . فیلم . گیف . ویس . آهنگ . متن ساده", "html", $back_panel, $messageId); 

            $db->query("UPDATE `user` SET `step` = 'set_ads' WHERE `from_id` = '$from_id'");
        }
        #==============================================# 
        elseif ($step == "set_caption") {
            if ($text) {

                $db->query("UPDATE `settings` SET `columnOne` = '$text' WHERE `type` = 'caption'");
                $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$admin'");
                $caption_sql = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnOne'] ?: "کپشن تنظیم نشده است...";
                $caption_set = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnTwo'];
                if ($caption_set == "AllFiles") {$All = "✅"; $noCaption = "";}
                elseif ($caption_set == "noAllFiles") {$All = ""; $noCaption = "✅";}
                
                sendMessage($from_id, "✅ کپشن با موفقیت تنظیم شد", "html", $panel, $message_id); 
                sendMessage($from_id, "متن کپشن : \n\n <code>$caption_sql</code> \n\n برای تنظیم روی دکمه ( ⚙️ تنظیم کپشن ) ، برای حذف روی دکمه ( 🗑 حذف کپشن ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                    [['text' => "همه ی اپلود شده ها $All", 'callback_data' => "manage_ads"], ['text' => "اپلود شده های بدون کپشن $noCaption", 'callback_data' => "set_caption"]],
                    [['text' => "⚙️ تنظیم کپشن", 'callback_data' => "set_caption"], ['text' => "🗑 حذف کپشن", 'callback_data' => "del_caption"]],
                    [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                    ]]));

            } else sendMessage($from_id, "❌ تنها متن میتوانید ارسال کنید", "html", $back_panel, $message_id); 
        }
        #=======================#
        elseif ($step == "set_seenLink") {
            if (preg_match('/^https:\/\/t.me\/(.*)/', $text)) {
                
                
                $db->query("UPDATE `settings` SET `type_id` = '$text' WHERE `type` = 'seen_link'");
                $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$admin'");

                $seen_link = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'seen_link'"))['type_id'] ?: "لینک تنظیم نشده است...";
                sendMessage($from_id, "✅ لینک با موفقیت تنظیم شد", "html", $panel, $message_id); 
                sendMessage($from_id, "لینک سین اجباری : \n\n $seen_link \n\n برای تنظیم روی دکمه ( ⚙️ تنظیم لینک ) ، برای حذف روی دکمه ( 🗑 حذف سین اجباری ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                    [['text' => "⚙️ تنظیم لینک", 'callback_data' => "set_seenLink"], ['text' => "🗑 حذف سین اجباری", 'callback_data' => "del_seenLink"]],
                    [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                    ]]));
            } else sendMessage($from_id, "⚠️ توجه داشته باشید که باید با <code>https://t.me/</code> و یا با @ شروع شود\nلطفا دوباره ارسال کنید", null, $back_panel, $message_id);
            
        }
        #=======================#
        elseif ($step == "set_ads") {
            
            $db->query("UPDATE `settings` SET `type_id` = '$message_id', `columnOne` = '$from_id'  WHERE `type` = 'ads'");
            
            $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$admin'");
            sendMessage($from_id, "✅ تبلیغ با موفقیت تنظیم شد", "markdown", $panel, $message_id);
            
            $messageId = ForwardMessage($from_id, $from_id, $message_id)->result->message_id; 
            sendMessage($from_id, " تبلیغ فعلی 👆👆👆 \n\n  برای تنظیم روی دکمه ( ⚙️ تنظیم تبلیغ ) ، برای حذف روی دکمه ( 🗑 حذف تبلیغ ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                [['text' => "⚙️ تنظیم تبلیغ", 'callback_data' => "set_ads"], ['text' => "🗑 حذف تبلیغ", 'callback_data' => "del_ads"]],
                [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                ]]), $$messageId); 
        }
        #==============================================#
        elseif ($data == "set_allCaption") {
            $db->query("UPDATE `settings` SET `columnTwo` = 'AllFiles'  WHERE `type` = 'caption'");

            $caption_sql = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnOne'] ?: "کپشن تنظیم نشده است...";
            $caption_set = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnTwo'];
            if ($caption_set == "AllFiles") {$All = "✅"; $noCaption = "";}
            elseif ($caption_set == "noAllFiles") {$All = ""; $noCaption = "✅";}
            editMessageText($from_id, $message_id, "متن کپشن : \n\n <code>$caption_sql</code> \n\n برای تنظیم روی دکمه ( ⚙️ تنظیم کپشن ) ، برای حذف روی دکمه ( 🗑 حذف کپشن ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                [['text' => "همه ی اپلود شده ها $All", 'callback_data' => "set_allCaption"], ['text' => "اپلود شده های بدون کپشن $noCaption", 'callback_data' => "set_noAllCaption"]],
                [['text' => "⚙️ تنظیم کپشن", 'callback_data' => "set_caption"], ['text' => "🗑 حذف کپشن", 'callback_data' => "del_caption"]],
                [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                ]]));

        } 
        elseif ($data == "set_noAllCaption") {
            $db->query("UPDATE `settings` SET `columnTwo` = 'noAllFiles'  WHERE `type` = 'caption'");
            
            $caption_sql = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnOne'] ?: "کپشن تنظیم نشده است...";
            $caption_set = mysqli_fetch_assoc($db->query("SELECT * FROM `settings` WHERE `type` = 'caption'"))['columnTwo'];
            if ($caption_set == "AllFiles") {$All = "✅"; $noCaption = "";}
            elseif ($caption_set == "noAllFiles") {$All = ""; $noCaption = "✅";}
            editMessageText($from_id, $message_id, "متن کپشن : \n\n <code>$caption_sql</code> \n\n برای تنظیم روی دکمه ( ⚙️ تنظیم کپشن ) ، برای حذف روی دکمه ( 🗑 حذف کپشن ) و برای بازگشت روی ( 🔙 بازگشت ) بزنید.", "html", json_encode(['inline_keyboard' => [
                [['text' => "همه ی اپلود شده ها $All", 'callback_data' => "set_allCaption"], ['text' => "اپلود شده های بدون کپشن $noCaption", 'callback_data' => "set_noAllCaption"]],
                [['text' => "⚙️ تنظیم کپشن", 'callback_data' => "set_caption"], ['text' => "🗑 حذف کپشن", 'callback_data' => "del_caption"]],
                [['text' => "🔙 بازگشت", 'callback_data' => "manage_ads"]]
                ]]));
        }
        #======================= set del time =======================#
        elseif ($text == '🗑 تنظیم حذف شدن') {
            $buttons = [[['text' =>  'برگشت 🔙'], ['text' => '0']]];
            for ($i = 1; $i < 100; $i++) {
                $pi = $i + 10;
                for ($i; $i < $pi; $i++) {
                    $button[] = ['text' => "$i"];
                }
                $buttons[] = $button;
                $button = [];
                $i--;
            }
            $buttons = json_encode(['keyboard' => $buttons]);
            sendMessage($from_id, "▪️ لطفا یک عدد را برای مدت زمان حذف شدن فایل وارد کنید .\nاز کیبورد زیر هم میتوانید کمک بگیرید.\n\nℹ️ همچنین برای حذف مدت زمان میتوانید بر روی دکمه ی 0 کلیک یا تایپ کنید.\n\n⚠️ توجه داشته باشید که به دقیقه حساب میشود", "markdown", $buttons, $message_id);
            $db->query("UPDATE `user` SET `step` = 'DeleteFile' WHERE `from_id` = '$admin'");
        }
        #=======================#
        elseif ($step == 'DeleteFile') {
            if (is_numeric($text)) {
                sendMessage($from_id, "✔️ مدت زمان با موفقیت تنظیم شد", null, $panel, $message_id);
                $db->query("UPDATE `user` SET `step` = 'none' WHERE `from_id` = '$admin'");
                $db->query("UPDATE `settings` SET `type_id` = '$text' WHERE `type` = 'del'");
            }
        }
    }
}else{
    joinSend($from_id);
};