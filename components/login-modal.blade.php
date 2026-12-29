@php
  $validator_message = Context::get('XE_VALIDATOR_MESSAGE');
  $validator_id = Context::get('XE_VALIDATOR_ID');
  $validator_type = Context::get('XE_VALIDATOR_MESSAGE_TYPE');
  $social_buttons = class_exists('Rhymix\Modules\Sociallogin\Api\SocialLogin') ? Rhymix\Modules\Sociallogin\Api\SocialLogin::getButtons() : '';
  $current_url = htmlspecialchars(getRequestUriByServerEnviroment(), ENT_COMPAT | ENT_HTML401, 'UTF-8', false);
@endphp
@load('login-modal.scss')

<!-- Login Modal -->
<div class="modal-overlay" id="loginModalOverlay">
  <div class="modal-container" id="loginModalContainer">
    <div class="modal-header">
      <h2 class="modal-title">{{ $lang->cmd_login }}</h2>
      <button type="button" class="modal-close" id="loginModalCloseBtn">
        <img src="../icons/close.svg" alt="{{ $lang->cmd_close }}">
      </button>
    </div>

    <div class="modal-body">
      @if($validator_message && $validator_id === 'modules/member/skins')
      <div @class(['validator-message', 'error' => $validator_type === 'error']) role="alert">{{ $validator_message }}</div>
      @endif

      <form id="loginForm" action="{{ getUrl() }}" method="post">
        <input type="hidden" name="module" value="member" />
        <input type="hidden" name="act" value="procMemberLogin" />
        <input type="hidden" name="success_return_url" value="{{ $current_url }}" />
        <input type="hidden" name="error_return_url" value="{{ $current_url }}" />
        <input type="hidden" name="xe_validator_id" value="modules/member/skins" />
        <input type="hidden" name="device_token" value="" />

        @if($layout_info->login_option === 'id')
        <div class="form-group">
          <label for="user_id" class="form-label">아이디</label>
          <input
            type="text"
            id="user_id"
            name="user_id"
            class="form-input"
            placeholder="hongildong"
            autocomplete="username"
            autocapitalize="none"
            required
          >
        </div>
        @else
        <div class="form-group">
          <label for="user_id" class="form-label">이메일 주소</label>
          <input
            type="email"
            id="user_id"
            name="user_id"
            class="form-input"
            placeholder="user@email.com"
            autocomplete="username"
            autocapitalize="none"
            required
          >
        </div>
        @endif

        <div class="form-group">
          <label for="password" class="form-label">비밀번호</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-input"
            placeholder="•••••••••"
            autocomplete="current-password"
            required
          >
        </div>

        <div class="form-options">
          <label class="checkbox-label">
            <input type="checkbox" name="keep_signed" id="keep_signed" value="Y" aria-describedby="loginKeepWarning">
            <span>{{ $lang->keep_signed }}</span>
          </label>
          <a href="{{ getUrl('', 'module', 'member', 'act','dispMemberFindAccount') }}" class="link-text" rel="nofollow">
            {{ $lang->cmd_find_member_account }}
          </a>
        </div>
        <p class="keep-warning" id="loginKeepWarning">{{ $lang->about_keep_warning }}</p>

        <button type="submit" class="btn-login">{{ $lang->cmd_login }}</button>
      </form>

      @if($social_buttons)
      <div class="login-divider"><span>또는</span></div>
      {!! $social_buttons !!}
      @endif

      <div class="form-footer">
        아직 회원이 아니신가요?
        <a href="{{ getUrl('', 'act','dispMemberSignUpForm') }}" class="link-signup" rel="nofollow">{{ $lang->cmd_signup }}</a>
      </div>
    </div>
  </div>
</div>

@if($validator_message && $validator_id === 'modules/member/skins')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const loginModalOverlay = document.getElementById('loginModalOverlay');
  if (loginModalOverlay) {
    loginModalOverlay.classList.add('active');
  }
});
</script>
@endif
