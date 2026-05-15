export function liveSearch(){
    const peopleList = document.getElementById("people-list");
    const searchInput = document.getElementById("search-live");
    let timeout = null;

    searchInput.addEventListener("keyup", async function () {
        clearTimeout(timeout);
        timeout = setTimeout(async () => {
            const search = this.value;
            const response = await fetch(
                `/result/search?search=${search}`
            );
            const people = await response.json();

            let html='';

            people.forEach((person,index) => {
                html+=`
                <p>
                     ${index+1}. ${person.nama} - ${person.umur} tahun
                </p>
                `;
            });

            peopleList.innerHTML=html;
        },300);
    });
}

