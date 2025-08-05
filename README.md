# ✨ Beautiful TodoList

모던하고 아름다운 할 일 관리 웹 애플리케이션입니다. 날짜별로 할 일을 관리하고 직관적인 캘린더 뷰를 제공합니다.

![TodoList Preview](https://img.shields.io/badge/Status-Active-brightgreen)
![PHP](https://img.shields.io/badge/PHP-Ready-blue)
![HTML5](https://img.shields.io/badge/HTML5-Ready-orange)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-yellow)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-v3-06B6D4)

## 🌟 주요 기능

- **📅 날짜별 할 일 관리**: 특정 날짜에 할 일을 추가하고 관리
- **📱 반응형 디자인**: 모바일과 데스크톱에서 완벽하게 동작
- **🎨 아름다운 UI**: Glassmorphism 효과와 그라디언트 배경
- **📊 캘린더 뷰**: 월별 캘린더에서 할 일 개수 확인 가능
- **💾 로컬 저장소**: 브라우저의 localStorage를 사용한 데이터 저장
- **✅ 체크박스 기능**: 완료된 할 일을 체크하여 관리
- **🗑️ 삭제 기능**: 불필요한 할 일을 쉽게 삭제

## 🛠️ 기술 스택

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Styling**: TailwindCSS v3 (CDN)
- **Icons**: Font Awesome 6.4.2
- **Storage**: Browser localStorage
- **Backend**: PHP (서버 환경에서 실행 시)

## 🚀 시작하기

### 요구사항

- 웹 브라우저 (Chrome, Firefox, Safari, Edge 등)
- PHP 환경 (선택사항 - 정적 HTML로도 동작)
- 인터넷 연결 (CDN 리소스 로드용)

### 설치 및 실행

1. **저장소 클론**
   ```bash
   git clone https://github.com/roughkyo/TodoList.git
   cd TodoList
   ```

2. **실행 방법**

   **방법 1: PHP 서버 사용**
   ```bash
   php -S localhost:8000
   ```
   브라우저에서 `http://localhost:8000` 접속

   **방법 2: 정적 파일로 실행**
   - `index.php` 파일을 브라우저에서 직접 열기
   - 또는 Live Server 등의 로컬 서버 사용

## 📖 사용법

### 기본 조작

1. **할 일 추가**: 입력 필드에 할 일을 입력하고 `+` 버튼 클릭 또는 Enter 키
2. **날짜 이동**: 좌우 화살표 버튼으로 날짜 변경
3. **할 일 완료**: 체크박스를 클릭하여 완료 표시
4. **할 일 삭제**: 휴지통 아이콘을 클릭하여 삭제

### 캘린더 기능

- **월별 보기**: 현재 월의 모든 날짜를 캘린더 형태로 표시
- **할 일 개수**: 각 날짜별로 등록된 할 일 개수를 뱃지로 표시
- **날짜 선택**: 캘린더의 날짜를 클릭하여 해당 날짜로 이동
- **오늘 표시**: 오늘 날짜와 선택된 날짜를 구분하여 표시

## 🎨 디자인 특징

- **Glassmorphism**: 반투명한 유리 효과
- **그라디언트 배경**: Purple → Pink → Blue 그라디언트
- **부드러운 애니메이션**: 호버 효과와 전환 애니메이션
- **아이콘**: Font Awesome을 사용한 직관적인 아이콘
- **반응형**: 다양한 화면 크기에 최적화

## 📂 프로젝트 구조

```
TodoList/
├── index.php          # 메인 애플리케이션 파일
└── README.md          # 프로젝트 문서
```

## 🔧 커스터마이징

### 색상 변경
TailwindCSS 클래스를 수정하여 색상 테마를 변경할 수 있습니다:
```css
/* 예: 보라색 테마를 파란색으로 변경 */
purple-400 → blue-400
purple-500 → blue-500
purple-700 → blue-700
```

### 아이콘 변경
Font Awesome 클래스를 수정하여 아이콘을 변경할 수 있습니다:
```html
<i class="fa-solid fa-clipboard-list"></i> <!-- 할 일 목록 아이콘 -->
<i class="fa-solid fa-plus"></i>           <!-- 추가 버튼 아이콘 -->
<i class="fa-solid fa-trash"></i>          <!-- 삭제 버튼 아이콘 -->
```

## 🗄️ 데이터 저장

앱은 브라우저의 `localStorage`를 사용하여 데이터를 저장합니다:

```javascript
// 데이터 구조 예시
{
  "2024-01-01": [
    { "text": "새해 계획 세우기", "done": false },
    { "text": "운동하기", "done": true }
  ],
  "2024-01-02": [
    { "text": "독서하기", "done": false }
  ]
}
```

## 🤝 기여하기

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 라이선스

이 프로젝트는 MIT 라이선스 하에 배포됩니다. 자세한 내용은 `LICENSE` 파일을 참조하세요.

## 🎯 향후 계획

- [ ] 카테고리별 할 일 분류
- [ ] 우선순위 설정 기능
- [ ] 반복 일정 설정
- [ ] 데이터 내보내기/가져오기
- [ ] 다크 모드 지원
- [ ] 알림 기능
- [ ] 팀 협업 기능

## 🐛 이슈 신고

버그를 발견하거나 기능 요청이 있으시면 [Issues](https://github.com/roughkyo/TodoList/issues)에 신고해 주세요.

## 📧 연락처

프로젝트 관련 문의: [Issues](https://github.com/roughkyo/TodoList/issues)

---

⭐ 이 프로젝트가 유용하다면 Star를 눌러주세요!
