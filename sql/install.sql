-- ============================================================
-- SCRM V2 Open 安装脚本（极简版）
-- 适用版本：SCRM V2 Open 1.0.0+
-- 数据库要求：MySQL 8.0+ / MariaDB 10.6+
-- 字符集：utf8mb4
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- 1. 客户表
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `scrm_open_customer`;
CREATE TABLE `scrm_open_customer` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '客户姓名',
  `phone` varchar(20) NOT NULL DEFAULT '' COMMENT '手机号',
  `wechat` varchar(64) NOT NULL DEFAULT '' COMMENT '微信号',
  `gender` tinyint NOT NULL DEFAULT 0 COMMENT '性别：0未知 1男 2女',
  `avatar` varchar(255) NOT NULL DEFAULT '' COMMENT '头像URL',
  `source` varchar(50) NOT NULL DEFAULT '' COMMENT '客户来源（渠道活码code）',
  `tag` varchar(500) NOT NULL DEFAULT '' COMMENT '标签（英文逗号分隔的tag_id）',
  `remark` text COMMENT '备注',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态：0禁用 1正常',
  `create_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
  `delete_time` int UNSIGNED DEFAULT NULL COMMENT '软删除时间',
  PRIMARY KEY (`id`),
  KEY `idx_phone` (`phone`),
  KEY `idx_source` (`source`),
  KEY `idx_create_time` (`create_time`),
  KEY `idx_delete_time` (`delete_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='客户表';

-- ------------------------------------------------------------
-- 2. 标签表
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `scrm_open_tag`;
CREATE TABLE `scrm_open_tag` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '标签名',
  `color` varchar(20) NOT NULL DEFAULT '' COMMENT '标签颜色（hex）',
  `sort` int NOT NULL DEFAULT 0 COMMENT '排序',
  `create_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='客户标签表';

-- ------------------------------------------------------------
-- 3. 渠道活码表
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `scrm_open_channel_code`;
CREATE TABLE `scrm_open_channel_code` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '活码名称',
  `code` varchar(32) NOT NULL DEFAULT '' COMMENT '活码唯一标识',
  `type` tinyint NOT NULL DEFAULT 1 COMMENT '类型：1单人 2多人',
  `staff_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '绑定员工ID（开源版未实现，仅占位）',
  `welcome_id` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '绑定的欢迎语ID',
  `scan_count` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '扫码次数',
  `customer_count` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '带来的客户数',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态：0禁用 1启用',
  `create_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_code` (`code`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='渠道活码表';

-- ------------------------------------------------------------
-- 4. 欢迎语表
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `scrm_open_welcome`;
CREATE TABLE `scrm_open_welcome` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '欢迎语名称',
  `content` text NOT NULL COMMENT '欢迎语内容',
  `trigger_type` tinyint NOT NULL DEFAULT 1 COMMENT '触发类型：1客户添加 2渠道活码',
  `match_rule` varchar(255) NOT NULL DEFAULT '' COMMENT '匹配规则（JSON）',
  `priority` int NOT NULL DEFAULT 0 COMMENT '优先级（数字越大越优先）',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态：0禁用 1启用',
  `send_count` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '发送次数',
  `create_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_trigger_type` (`trigger_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='欢迎语表';

-- ------------------------------------------------------------
-- 5. 管理员账号表（开源版内置，完整版对接 NiuCloud 框架）
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `scrm_open_admin`;
CREATE TABLE `scrm_open_admin` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `username` varchar(50) NOT NULL DEFAULT '' COMMENT '用户名',
  `password` varchar(255) NOT NULL DEFAULT '' COMMENT '密码（bcrypt）',
  `name` varchar(50) NOT NULL DEFAULT '' COMMENT '姓名',
  `role` varchar(20) NOT NULL DEFAULT 'admin' COMMENT '角色：admin / operator',
  `last_login_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '最后登录时间',
  `last_login_ip` varchar(50) NOT NULL DEFAULT '' COMMENT '最后登录IP',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '状态：0禁用 1正常',
  `create_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
  `update_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='管理员表';

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- 演示数据（seed.sql）
-- 密码：admin123（已 bcrypt 加密，仅供测试）
-- ============================================================
INSERT INTO `scrm_open_admin` (`username`, `password`, `name`, `role`, `status`, `create_time`, `update_time`) VALUES
('admin', '$2y$10$8K1p/a0dRTuI2DvP/gG2Lu7n9gW5sK0Z7WjQO8xZ5y3W2c.vQ6e.m', '超级管理员', 'admin', 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT INTO `scrm_open_tag` (`name`, `color`, `sort`, `create_time`, `update_time`) VALUES
('新客户', '#409EFF', 100, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('高意向', '#67C23A', 90, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('已成交', '#E6A23C', 80, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('沉默客户', '#909399', 70, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('待跟进', '#F56C6C', 60, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT INTO `scrm_open_welcome` (`name`, `content`, `trigger_type`, `priority`, `status`, `create_time`, `update_time`) VALUES
('默认欢迎语', '您好，欢迎添加！请问有什么可以帮您？', 1, 0, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('新客优惠', '🎉 欢迎新朋友！首次下单立享 9 折优惠，回复"优惠"领取。', 1, 10, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT INTO `scrm_open_channel_code` (`name`, `code`, `type`, `welcome_id`, `scan_count`, `customer_count`, `status`, `create_time`, `update_time`) VALUES
('抖音渠道', 'DY2026', 1, 2, 128, 95, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('小红书渠道', 'XHS2026', 1, 1, 86, 62, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('朋友圈渠道', 'PYQ2026', 1, 1, 215, 178, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT INTO `scrm_open_customer` (`name`, `phone`, `wechat`, `gender`, `source`, `tag`, `remark`, `create_time`, `update_time`) VALUES
('张三', '13800138001', 'zhangsan_wx', 1, 'DY2026', '1,2', '抖音引流，对产品感兴趣', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('李四', '13800138002', 'lisi_wx', 2, 'XHS2026', '1', '小红书咨询，需要跟进', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('王五', '13800138003', 'wangwu_wx', 1, 'PYQ2026', '3', '已成交老客户，可推荐', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('赵六', '13800138004', 'zhaoliu_wx', 1, 'DY2026', '4', '沉默 30 天，需唤醒', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('钱七', '13800138005', 'qianqi_wx', 2, 'XHS2026', '1,5', '待跟进', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('孙八', '13800138006', 'sunba_wx', 1, 'PYQ2026', '2,3', '高意向已成交', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('周九', '13800138007', 'zhoujiu_wx', 2, 'DY2026', '1', '新客户', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('吴十', '13800138008', 'wushi_wx', 1, 'XHS2026', '1,2', '抖音高意向', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('郑十一', '13800138009', 'zheng_wx', 1, 'PYQ2026', '5', '朋友圈待跟进', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('王十二', '13800138010', 'wang12_wx', 2, 'DY2026', '1,2,3', '全标签测试', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- ============================================================
-- 安装完成
-- ============================================================
