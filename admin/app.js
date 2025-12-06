// Базовая функция загрузки курсов с сервера
async function loadCourses() {
  const coursesContainer = document.getElementById("coursesContainer");
  if (!coursesContainer) return;

  const searchInput = document.getElementById("searchInput");
  const sortSelect = document.getElementById("sortSelect");

  // Фильтры
  const typeAll   = document.getElementById("typeAll");
  const typeCourse = document.getElementById("typeCourse");
  const typeProf   = document.getElementById("typeProfession");

  const levelAll     = document.getElementById("levelAll");
  const levelBeg     = document.getElementById("levelBeginner");
  const levelAdv     = document.getElementById("levelAdvanced");

  const hasJobToggle = document.getElementById("hasJobToggle");
  const durationFrom = document.getElementById("durationFrom");
  const durationTo   = document.getElementById("durationTo");
  const professionFilter = document.getElementById("professionFilter");

  const params = new URLSearchParams();

  // Поиск по названию/профессии
  if (searchInput && searchInput.value.trim() !== "") {
    params.append("search", searchInput.value.trim());
  }

  // Тип
  if (!typeAll.checked) {
    if (typeCourse.checked && !typeProf.checked) {
      params.append("type", "Курс");
    } else if (!typeCourse.checked && typeProf.checked) {
      params.append("type", "Профессия");
    }
    // если оба / ни один – без фильтра
  }

  // Уровень
  if (!levelAll.checked) {
    if (levelBeg.checked && !levelAdv.checked) {
      params.append("level", "Для новичков");
    } else if (!levelBeg.checked && levelAdv.checked) {
      params.append("level", "Для продвинутых");
    }
  }

  // С трудоустройством
  if (hasJobToggle.checked) {
    params.append("has_job", "yes");  // только с трудоустройством
  }

  // Длительность
  if (durationFrom.value !== "") {
    params.append("duration_from", durationFrom.value);
  }
  if (durationTo.value !== "") {
    params.append("duration_to", durationTo.value);
  }

  // Фильтр по профессии
  if (professionFilter.value.trim() !== "") {
    params.append("profession", professionFilter.value.trim());
  }

  // Сортировка
  if (sortSelect && sortSelect.value !== "none") {
    params.append("sort", sortSelect.value);
  }

  params.append("action", "list");

  coursesContainer.innerHTML = `<div class="empty-state">Загружаем данные...</div>`;

  try {
    const response = await fetch("courses.php?" + params.toString());
    const data = await response.json();

    if (!data.success) {
      coursesContainer.innerHTML = `<div class="empty-state">Ошибка: ${data.error || "Не удалось загрузить данные"}</div>`;
      return;
    }

    const courses = data.courses || [];

    if (courses.length === 0) {
      coursesContainer.innerHTML = `<div class="empty-state">Курсы не найдены. Попробуй изменить фильтры.</div>`;
      return;
    }

    coursesContainer.innerHTML = "";
    courses.forEach(c => {
      const card = document.createElement("div");
      card.className = "course-card";
      card.innerHTML = `
        <div class="course-main">
          <div class="course-topline">
            <span class="badge">${c.type}</span>
            <span class="badge badge-violet">${c.level}</span>
            ${c.has_job ? '<span class="badge badge-green">С трудоустройством</span>' : ""}
            <span class="course-id">ID: ${c.id}</span>
          </div>
          <div class="course-title">${c.title}</div>
          <div class="course-meta">
            Профессия: ${c.profession || "—"} · Длительность: ${c.duration_months} мес · Рейтинг: ${c.rating}
          </div>
        </div>
        <div class="course-right">
          <div class="course-thumb"></div>
          <div class="course-price">${Number(c.price).toLocaleString("ru-RU")} ₸</div>
        </div>
      `;
      coursesContainer.appendChild(card);
    });
  } catch (e) {
    console.error(e);
    coursesContainer.innerHTML = `<div class="empty-state">Ошибка загрузки данных. Проверь сервер и консоль.</div>`;
  }
}

// ------------ CRUD (добавление / обновление / удаление) ------------
async function sendCourse(action) {
  const msg = document.getElementById("crudMessage");
  if (msg) msg.textContent = "";

  const id         = document.getElementById("formId").value;
  const title      = document.getElementById("formTitle").value.trim();
  const type       = document.getElementById("formType").value;
  const level      = document.getElementById("formLevel").value;
  const hasJob     = document.getElementById("formHasJob").value; // 'yes'/'no'
  const duration   = document.getElementById("formDuration").value;
  const profession = document.getElementById("formProfession").value.trim();
  const price      = document.getElementById("formPrice").value;
  const rating     = document.getElementById("formRating").value;

  const formData = new URLSearchParams();
  formData.append("title", title);
  formData.append("type", type);
  formData.append("level", level);
  formData.append("has_job", hasJob);
  formData.append("duration", duration);
  formData.append("profession", profession);
  formData.append("price", price);
  formData.append("rating", rating);

  if (action === "update" || action === "delete") {
    if (!id) {
      if (msg) msg.textContent = "Укажи ID курса для обновления/удаления.";
      return;
    }
    formData.append("id", id);
  }

  try {
    const response = await fetch("courses.php?action=" + action, {
      method: "POST",
      body: formData,
    });
    const data = await response.json();

    if (!data.success) {
      if (msg) msg.textContent = "Ошибка: " + (data.error || "операция не выполнена");
    } else {
      if (msg) msg.textContent = "Операция успешно выполнена.";
      await loadCourses();
    }
  } catch (e) {
    console.error(e);
    if (msg) msg.textContent = "Ошибка при запросе к серверу.";
  }
}

// ------------ Статистика ------------
async function loadStats() {
  const statsContent = document.getElementById("statsContent");
  if (!statsContent) return;

  statsContent.innerHTML = `<p style="margin:0;font-size:11px;">Считаем статистику...</p>`;

  try {
    const response = await fetch("courses.php?action=stats");
    const data = await response.json();

    if (!data.success) {
      statsContent.innerHTML = `<p style="margin:0;font-size:11px;">Ошибка: ${data.error || "не удалось получить статистику"}</p>`;
      return;
    }

    let html = "";
    html += `<p>Всего курсов: <b>${data.total_courses}</b></p>`;
    html += `<p>Средняя цена: <b>${Number(data.avg_price).toLocaleString("ru-RU")} ₸</b></p>`;
    html += `<p>Средняя длительность: <b>${data.avg_duration} мес</b></p>`;

    if (data.by_type && data.by_type.length > 0) {
      html += `<p><b>По типам:</b></p><ul>`;
      data.by_type.forEach(row => {
        html += `<li>${row.type}: ${row.cnt} шт., средняя цена ${Number(row.avg_price).toLocaleString("ru-RU")} ₸</li>`;
      });
      html += `</ul>`;
    }

    html += `<p style="font-size:11px;opacity:0.8;">Перекрестный запрос (users × courses): сочетаний пользователь–курс: <b>${data.user_course_pairs}</b></p>`;

    statsContent.innerHTML = html;
  } catch (e) {
    console.error(e);
    statsContent.innerHTML = `<p style="margin:0;font-size:11px;">Ошибка при получении статистики.</p>`;
  }
}

// ------------ Привязка кнопок ------------
window.addEventListener("DOMContentLoaded", () => {
  // Загрузка данных при старте
  loadCourses();

  const btnShowAll = document.getElementById("btnShowAll");
  const btnSearch  = document.getElementById("btnSearch");
  const btnCompute = document.getElementById("btnCompute");
  const sortSelect = document.getElementById("sortSelect");

  const btnAdd2    = document.getElementById("btnAdd2");
  const btnUpdate2 = document.getElementById("btnUpdate2");
  const btnDelete2 = document.getElementById("btnDelete2");

  if (btnShowAll) btnShowAll.addEventListener("click", (e) => {
    e.preventDefault();
    document.getElementById("searchInput").value = "";
    loadCourses();
  });

  if (btnSearch) btnSearch.addEventListener("click", (e) => {
    e.preventDefault();
    loadCourses();
  });

  if (sortSelect) sortSelect.addEventListener("change", () => {
    loadCourses();
  });

  if (btnAdd2)    btnAdd2.addEventListener("click",   (e) => { e.preventDefault(); sendCourse("add"); });
  if (btnUpdate2) btnUpdate2.addEventListener("click",(e) => { e.preventDefault(); sendCourse("update"); });
  if (btnDelete2) btnDelete2.addEventListener("click",(e) => { e.preventDefault(); sendCourse("delete"); });

  if (btnCompute) btnCompute.addEventListener("click",(e) => {
    e.preventDefault();
    loadStats();
  });

  // Фильтры "Выбрать все"
  const typeAll   = document.getElementById("typeAll");
  const typeCourse = document.getElementById("typeCourse");
  const typeProf   = document.getElementById("typeProfession");
  if (typeAll && typeCourse && typeProf) {
    typeAll.addEventListener("change", () => {
      if (typeAll.checked) {
        typeCourse.checked = false;
        typeProf.checked   = false;
      }
      loadCourses();
    });
    typeCourse.addEventListener("change", () => {
      if (typeCourse.checked) typeAll.checked = false;
      loadCourses();
    });
    typeProf.addEventListener("change", () => {
      if (typeProf.checked) typeAll.checked = false;
      loadCourses();
    });
  }

  const levelAll     = document.getElementById("levelAll");
  const levelBeg     = document.getElementById("levelBeginner");
  const levelAdv     = document.getElementById("levelAdvanced");
  if (levelAll && levelBeg && levelAdv) {
    levelAll.addEventListener("change", () => {
      if (levelAll.checked) {
        levelBeg.checked = false;
        levelAdv.checked = false;
      }
      loadCourses();
    });
    levelBeg.addEventListener("change", () => {
      if (levelBeg.checked) levelAll.checked = false;
      loadCourses();
    });
    levelAdv.addEventListener("change", () => {
      if (levelAdv.checked) levelAll.checked = false;
      loadCourses();
    });
  }

  const hasJobToggle = document.getElementById("hasJobToggle");
  const durationFrom = document.getElementById("durationFrom");
  const durationTo   = document.getElementById("durationTo");
  const professionFilter = document.getElementById("professionFilter");

  if (hasJobToggle) hasJobToggle.addEventListener("change", loadCourses);
  if (durationFrom) durationFrom.addEventListener("change", loadCourses);
  if (durationTo)   durationTo.addEventListener("change", loadCourses);
  if (professionFilter) professionFilter.addEventListener("keyup", (e) => {
    if (e.key === "Enter") loadCourses();
  });
});
