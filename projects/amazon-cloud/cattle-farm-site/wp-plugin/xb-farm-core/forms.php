<?php
// 表单模板库：由部署源表单生成。剥离假提交，补 name/蜜罐/标记。
if (!defined('ABSPATH')) exit;
$xb_forms = array(
  'front' => '<form class="rv inq-form" data-inq data-xbform="inquiry" data-source="front">
        <div class="xb-hp" aria-hidden="true"><label>请勿填写此栏<input type="text" name="xb_hp" tabindex="-1" autocomplete="off"></label></div>
        <div class="fld"><label for="cn">称呼</label><input id="cn" name="cn" type="text" placeholder="王先生" required></div>
        <div class="fld"><label for="cp">联系电话</label><input id="cp" name="cp" type="tel" placeholder="便于回电" required></div>
        <div class="fld"><label for="cw">想买什么</label><input id="cw" name="cw" type="text" placeholder="例：西冷，每月 200 斤，做牛排" required></div>
        <div class="fld"><label for="cm">备注（选填）</label><textarea id="cm" name="cm" rows="2" placeholder="厚度、包装、要不要代分割"></textarea></div>
        <button type="submit" class="sub">提交询价</button>
        <p class="form-note">本站不支持在线下单。提交后我们按你说的规格报价。</p>
      </form>',
  'beef' => '<form class="rv inq-form" data-inq data-xbform="inquiry" data-source="beef">
        <div class="xb-hp" aria-hidden="true"><label>请勿填写此栏<input type="text" name="xb_hp" tabindex="-1" autocomplete="off"></label></div>
        <div class="fld"><label for="cn">称呼</label><input id="cn" name="cn" type="text" placeholder="王先生" required></div>
        <div class="fld"><label for="cp">联系电话</label><input id="cp" name="cp" type="tel" placeholder="便于回电" required></div>
        <div class="fld"><label for="cw">想买什么</label><input id="cw" name="cw" type="text" placeholder="例：西冷，每月 200 斤，做牛排" required></div>
        <div class="fld"><label for="cm">备注（选填）</label><textarea id="cm" name="cm" rows="2" placeholder="厚度、包装、要不要代分割"></textarea></div>
        <button type="submit" class="sub">提交询价</button>
        <p class="form-note">本站不支持在线下单。提交后我们按你说的规格报价。</p>
      </form>',
  'tea' => '<form class="rv inq-form" data-inq data-xbform="inquiry" data-source="tea">
        <div class="xb-hp" aria-hidden="true"><label>请勿填写此栏<input type="text" name="xb_hp" tabindex="-1" autocomplete="off"></label></div>
        <div class="fld"><label for="cn">称呼</label><input id="cn" name="cn" type="text" placeholder="王先生" required></div>
        <div class="fld"><label for="cp">联系电话</label><input id="cp" name="cp" type="tel" placeholder="便于回电" required></div>
        <div class="fld"><label for="cw">想买什么</label><input id="cw" name="cw" type="text" placeholder="例：西冷，每月 200 斤，做牛排" required></div>
        <div class="fld"><label for="cm">备注（选填）</label><textarea id="cm" name="cm" rows="2" placeholder="厚度、包装、要不要代分割"></textarea></div>
        <button type="submit" class="sub">提交询价</button>
        <p class="form-note">本站不支持在线下单。提交后我们按你说的规格报价。</p>
      </form>',
  'b2b' => '<form class="rv inq-form" data-inq data-xbform="inquiry" data-source="b2b">
        <div class="xb-hp" aria-hidden="true"><label>请勿填写此栏<input type="text" name="xb_hp" tabindex="-1" autocomplete="off"></label></div>
        <div class="fld"><label for="cn">称呼</label><input id="cn" name="cn" type="text" placeholder="王先生" required></div>
        <div class="fld"><label for="cp">联系电话</label><input id="cp" name="cp" type="tel" placeholder="便于回电" required></div>
        <div class="fld"><label for="cw">想买什么</label><input id="cw" name="cw" type="text" placeholder="例：西冷，每月 200 斤，做牛排" required></div>
        <div class="fld"><label for="cm">备注（选填）</label><textarea id="cm" name="cm" rows="2" placeholder="厚度、包装、要不要代分割"></textarea></div>
        <button type="submit" class="sub">提交询价</button>
        <p class="form-note">本站不支持在线下单。提交后我们按你说的规格报价。</p>
      </form>',
  'certs' => '<form class="rv" data-xbform="inquiry" data-source="certs">
        <div class="xb-hp" aria-hidden="true"><label>请勿填写此栏<input type="text" name="xb_hp" tabindex="-1" autocomplete="off"></label></div>
        <div class="f2">
          <div class="fld"><label for="vn">称呼</label><input id="vn" type="text" placeholder="王先生" required name="vn"></div>
          <div class="fld"><label for="vp">联系电话</label><input id="vp" type="tel" placeholder="便于回电" required name="vp"></div>
        </div>
        <div class="fld"><label for="vs">所需文件</label>
          <select id="vs" name="vs">
            <option>动物检疫合格证明</option>
            <option>食品生产许可证</option>
            <option>脂肪酸组成检测报告</option>
            <option>动物疫病净化创建场</option>
            <option>产地环境检测</option>
            <option>以上全部（企业采购）</option>
          </select>
        </div>
        <div class="fld"><label for="vm">补充说明</label><textarea id="vm" placeholder="采购品类、批次、主体名称或其他要求" name="vm"></textarea></div>
        <button type="submit" class="sub">提交请求</button>
        <p class="form-note">我们只把证照用于本次采购核验，不作其他用途。</p>
      </form>',
  'visit' => '<form class="rv" data-xbform="inquiry" data-source="visit">
        <div class="xb-hp" aria-hidden="true"><label>请勿填写此栏<input type="text" name="xb_hp" tabindex="-1" autocomplete="off"></label></div>
        <div class="f2">
          <div class="fld"><label for="zn">称呼</label><input id="zn" type="text" placeholder="王先生" required name="zn"></div>
          <div class="fld"><label for="zp">联系电话</label><input id="zp" type="tel" placeholder="便于回电" required name="zp"></div>
        </div>
        <div class="f2">
          <div class="fld"><label for="zc">参观人数</label><input id="zc" type="number" min="1" max="200" placeholder="如 3" required name="zc"></div>
          <div class="fld"><label for="zd">期望日期</label><input id="zd" type="date" required name="zd"></div>
        </div>
        <div class="fld"><label for="zt">参观内容</label>
          <select id="zt" name="zt">
            <option>牛舍 + 油茶园（常规路线）</option>
            <option>只看牛舍</option>
            <option>只看油茶园与晒场</option>
            <option>团体研学（需函件）</option>
          </select>
        </div>
        <div class="fld"><label for="zm">备注</label><textarea id="zm" placeholder="是否需要讲解、有无儿童随行、近期是否到过其他养殖场" name="zm"></textarea></div>
        <button type="submit" class="sub">提交预约</button>
        <p class="form-note">预约成功后我们会电话确认；未确认的到访恕不接待，请理解。</p>
      </form>',
  'supply' => '<form class="rv" data-xbform="inquiry" data-source="supply">
        <div class="xb-hp" aria-hidden="true"><label>请勿填写此栏<input type="text" name="xb_hp" tabindex="-1" autocomplete="off"></label></div>
        <div class="f2">
          <div class="fld"><label for="sn">联系人</label><input id="sn" type="text" placeholder="姓名" required name="sn"></div>
          <div class="fld"><label for="sp">联系电话</label><input id="sp" type="tel" placeholder="便于回电" required name="sp"></div>
        </div>
        <div class="f2">
          <div class="fld"><label for="sc">单位名称</label><input id="sc" type="text" placeholder="餐厅 / 食堂 / 批发" name="sc"></div>
          <div class="fld"><label for="st">采购类型</label>
            <select id="st" name="st">
              <option>牛肉 · 按部位</option>
              <option>牛肉 · 整条 / 整扇</option>
              <option>山茶油 · 餐饮装</option>
              <option>山茶油 · 礼盒 / 定制</option>
              <option>牛肉 + 茶油组合</option>
              <option>样品 / 试菜</option>
            </select>
          </div>
        </div>
        <div class="f2">
          <div class="fld"><label for="sq">预计采购量</label><input id="sq" type="text" placeholder="如 每周 30kg / 每月 20 箱" name="sq"></div>
          <div class="fld"><label for="sd">期望到货</label><input id="sd" type="date" name="sd"></div>
        </div>
        <div class="fld"><label for="sm">规格需求</label><textarea id="sm" placeholder="部位与厚度、整条还是分切、包装要求、是否需要样品" name="sm"></textarea></div>
        <button type="submit" class="sub">获取报价</button>
        <p class="form-note">已在页面上加过的询价清单，会自动填入这里。</p>
      </form>',
  'talk' => '<form class="rv" enctype="multipart/form-data" data-xbform="message" data-source="talk">
        <div class="xb-hp" aria-hidden="true"><label>请勿填写此栏<input type="text" name="xb_hp" tabindex="-1" autocomplete="off"></label></div>
        <div class="f2">
          <div class="fld"><label for="tn">称呼</label><input id="tn" type="text" placeholder="可用化名" required name="tn"></div>
          <div class="fld"><label for="tp">联系方式</label><input id="tp" type="tel" placeholder="仅用于回复，不公开" name="tp"></div>
        </div>
        <div class="f2">
          <div class="fld"><label for="tt">话题类型</label>
            <select id="tt" name="tt">
              <option>产品讨论 · 牛肉</option>
              <option>产品讨论 · 山茶油</option>
              <option>文章讨论</option>
              <option>实地实拍</option>
              <option>其他</option>
            </select>
          </div>
          <div class="fld"><label for="ts">标题</label><input id="ts" type="text" placeholder="一句话说清" required name="ts"></div>
        </div>
        <div class="fld"><label for="tc">内容</label><textarea id="tc" placeholder="具体做法、遇到的问题、看到的实景…" required name="tc"></textarea></div>
        <div class="fld"><label for="tf">照片（可选，最多 3 张）</label><input id="tf" type="file" accept="image/*" multiple name="photos[]"></div>
        <button type="submit" class="sub">提交，等待审核</button>
        <p class="form-note">提交即表示同意我们在本站发布该内容与照片。不通过的不另行通知。</p>
      </form>',
);
return $xb_forms;