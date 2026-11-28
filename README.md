# taeho's Light Core Theme (v1.5)

> 무겁고 복잡한 상용 테마가 마음에 안 들어 직접 만든 심플하고 강력한 워드프레스 맞춤형 테마  
> 현재 [https://blogger.pe.kr](https://blogger.pe.kr) 에서 실제 운영 및 사용 중

가볍고, 작고, 빠른 고성능 맞춤형 워드프레스 테마입니다.  
불필요한 서드파티 라이브러리(Bootstrap, jQuery 등)의 오버헤드를 철저히 배제하고, 순수 시맨틱 마크업과 모던 CSS 및 네이티브 JS로 구현되어 탁월한 페이지 로딩 속도와 코어 웹 바이탈(Core Web Vitals) 100점 달성을 목표로 개발되었습니다.

- **블로그 사이트**: [https://blogger.pe.kr](https://blogger.pe.kr)
- **개발자/운영자**: taeho (`unicenter@naver.com`)
- **라이선스**: GNU General Public License v2 or later

---

## 🌟 주요 특징 (Key Features)

### 1. 극대화된 경량화 및 속도 (Zero Bloatware)
- 무거운 외부 프레임워크나 렌더 블로킹 스크립트 없이 순수 HTML/CSS/JS로 구현
- 시스템 기본 폰트 스택(`system-ui`, `-apple-system`, `Segoe UI`, `Roboto` 등) 활용으로 웹폰트 지연 제거
- 필요한 CSS만 로드하는 인라인/동적 CSS 최적화

### 2. 세밀한 동적 레이아웃 제어 (Customizer 지원)
- **실시간 미리보기 지원**: 워드프레스 기본 '사용자 정의(Customizer)'에서 테마 레이아웃 설정 가능
- **가변 컨테이너 폭**: 전체 컨테이너 너비(1000px ~ 1600px) 슬라이더 조절
- **사이드바 폭 및 간격 조절**: 사이드바 너비(200px ~ 600px) 및 본문/사이드바 간격(Layout Gap) 실시간 반영
- **CSS Grid & Flexbox 기반**: 유연하고 반응성이 뛰어난 현대적인 반응형 그리드 구조

### 3. 강력한 보안 강화 (Security by Design)
- 불필요한 메타 태그 제거 (`wp_generator`, `wlwmanifest_link`, `rsd_link` 등 노출 차단)
- 워드프레스 버전 정보 제거로 악의적인 버전 스캔 및 공격 표면 최소화
- 입력/출력 단계에서 철저한 Sanitization 및 Escaping 처리

### 4. 블로그 및 콘텐츠 UX 최적화 (v1.5)
- **독서 진행률 표시바 (Reading Progress Bar)**: 글을 읽는 동안 상단에 스크롤 진행도를 시각적으로 안내
- **단정한 카드형 포스트 레이아웃**: 호버 인터랙션과 깔끔한 타이포그래피, 가독성 높은 제목 링크 밑줄 처리
- **작성자 프로필 (Author Bio Box)**:
  - 개별 포스트 하단에 작성자 프로필 카드 제공 (Customizer에서 On/Off 토글 지원)
  - "프로필 보기" 버튼을 통한 소개 페이지 연결
- **전용 사이드바 프로필 위젯 & 쇼트코드**:
  - `[태호의 블로그] 작성자 프로필` 전용 위젯 제공
  - 원하는 위치 어디든 삽입 가능한 `[taeho_profile]` 쇼트코드 내장
- **모던 테이블 & 코드 블록 스타일**: 모바일에서도 가로 스크롤 가능한 깔끔한 테두리와 폰트 렌더링

---

## 📂 테마 디렉터리 구조

```text
wp-taeho-theme/
├── 404.php                 # 404 페이지 템플릿
├── archive.php             # 카테고리/태그/날짜별 아카이브 템플릿
├── footer.php              # 푸터 템플릿 (스크롤바, 모바일 메뉴 제어 JS 포함)
├── functions.php           # 테마 기능 등록 및 스크립트/스타일 로드
├── header.php              # 헤더 섹션, 네비게이션, 독서 진행바
├── index.php               # 기본 폴백 템플릿
├── search.php              # 검색 결과 템플릿
├── searchform.php          # 검색 폼 마크업
├── single.php              # 단일 포스트 템플릿 (프로필 박스, 이전/다음 글)
├── style.css               # 테마 정의 및 글로벌 모던 CSS (v1.5)
├── inc/
│   ├── customizer.php      # 워드프레스 Customizer API 연동 (레이아웃, 색상, 표시 옵션)
│   ├── profile-widget.php  # 전용 작성자 프로필 위젯 및 [taeho_profile] 쇼트코드
│   └── security.php        # 워드프레스 보안 최적화 및 불필요 헤더 정리
├── js/
│   └── customize-preview.js# Customizer 실시간 미리보기 스크립트
└── template-parts/
    ├── content.php         # 포스트 카드 템플릿
    └── content-none.php    # 검색/글 없음 안내 템플릿
```

---

## ⚙️ 설치 및 적용 방법

1. 워드프레스 테마 디렉터리(`wp-content/themes/`)에 본 저장소를 클론하거나 업로드합니다.
   ```bash
   cd /var/www/html/wp-content/themes
   git clone https://github.com/taeho9/wp_taeho_theme.git wp-taeho-theme
   ```
2. 워드프레스 관리자 화면 > **외모(Appearance)** > **테마(Themes)**로 이동합니다.
3. **taeho's Light Core theme**을 찾아 **활성화(Activate)**합니다.
4. **외모 > 사용자 정의하기(Customize)**로 이동하여 사이트 너비, 사이드바 크기, 프로필 표시 여부 등을 원하는 대로 조정합니다.

---

## 💡 위젯 및 쇼트코드 활용

- **사이드바 프로필 위젯**:  
  **외모 > 위젯**에서 `[태호의 블로그] 작성자 프로필` 블록을 사이드바 영역에 드래그하거나 추가합니다.
- **쇼트코드 사용**:  
  페이지나 본문 원하는 위치에 `[taeho_profile]`을 입력하면 스타일이 적용된 프로필 카드가 렌더링됩니다.

---

## 📄 라이선스 (License)

GPL-2.0 or later. 자유롭게 수정하고 활용할 수 있습니다.
