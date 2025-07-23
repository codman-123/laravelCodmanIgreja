async function buscarInformacoes(url) {
    try{
        let response = await fetch(url);
        dados = await response.json();
        return dados;
    }   catch(e){
        console.log(e);
    } 
}

//sedes
function onDelete(button){
    const formDelete = document.querySelector("#formDeleteSede");
    formDelete.action = button.value;
    const input = button.querySelector(".itemValueSede");
    formDelete.querySelector("#itemSede").innerText = input.value;
}

async function onUpdate(button){
    let texto = button.value;
    const form = document.querySelector("#formSede");
    const url = texto.replace("/edit","");
    let dados = await buscarInformacoes(button.value);
    const method = document.createElement("input");
    method.setAttribute("type","hidden");
    method.setAttribute("name","_method");
    method.setAttribute("value","put");
    form.appendChild(method);
 
    form.action = url;
    form.querySelector("#nome").value = dados["sede"].nome
    form.querySelector("#email").value = dados["sede"].email
    form.querySelector("#telefone").value = dados["sede"].telefone
    form.querySelector("#data").value = dados["sede"].data_fundacao
    form.querySelector("#capacidade").value = dados["sede"].capacidade_de_alunos
    form.querySelector("#tipo").value = dados["sede"].tipo_de_sede
    form.querySelectorAll(".statusOptions").forEach( (e) => {
        if(e.value == dados["sede"].status){
            e.selected = true;
        }
    });
    form.querySelectorAll(".provinciaOptions").forEach( (e) => {
        if(e.value == dados["sede"].provincia_id){
            e.selected = true;
        }
    });

}

// actividade
function onDeleteActividade(button){
    const formDelete = document.querySelector("#formDeleteActividade");
    formDelete.action = button.value;
    const input = button.querySelector(".itemValueActividade");
    formDelete.querySelector("#itemActividade").innerText = input.value;
}
async function onUpdateActividade(button){
    let texto = button.value;
    const form = document.querySelector("#formActividade");
    const url = texto.replace("/edit","");
    let dados = await buscarInformacoes(button.value);
    console.log(dados);
    const method = document.createElement("input");
    method.setAttribute("type","hidden");
    method.setAttribute("name","_method");
    method.setAttribute("value","put");
    form.appendChild(method);
    form.action = url;
    form.querySelector("#nome").value = dados["actividade"].nome
    form.querySelector("#descricao").value = dados["actividade"].descricao
    form.querySelector("#data_inicio").value = dados["actividade"].data_inicio
    form.querySelector("#data_fim").value = dados["actividade"].data_fim
    
    form.querySelector("#horario_inicio").value = dados["actividade"].horario_inicio
    form.querySelector("#horario_fim").value = dados["actividade"].horario_fim
    form.querySelector("#local").value = dados["actividade"].local
    form.querySelectorAll(".sedeOptions").forEach( (e) => {
        if(e.value == dados["actividade"].sede_id){
            e.selected = true;
        }
    });
    form.querySelectorAll(".statusOptions").forEach( (e) => {
        if(e.value == dados["actividade"].status){
            e.selected = true;
        }
    });
}


function visualizarDescricao(id,descricao,img_url){
    const paragraph = document.querySelector(`#${id}`);
    const modalBody = document.querySelector("#modal_body");
    const img = document.createElement('img');
    img.setAttribute("src",`http://${window.location.host}/storage/${img_url}`);
    img.setAttribute("class",'col-2');
    img.setAttribute("width",'50px');
    img.setAttribute("heigth",'50px');
    img.setAttribute("style",'border-radius : 100%');
    paragraph.innerText = descricao;
    modalBody.appendChild(img);
}

// cursos
function onDeleteCurso(button){
    const formDelete = document.querySelector("#formDeleteCurso");
    formDelete.action = button.value;
    const input = button.querySelector(".itemValueCurso");
    formDelete.querySelector("#itemCurso").innerText = input.value;
}



async function onUpdateCurso(button,status,sede_id){
    
    let texto = button.value;
    const form = document.querySelector("#formCurso");
    
    form.querySelectorAll(".statusOptions").forEach( (e) => {
        if(e.value == status){
            e.selected = true;
        }
    });

    form.querySelectorAll(".sedeOptions").forEach( (e) => {
        if(e.value == sede_id){
            e.selected = true;
        }
    });
    const url = texto.replace("/edit","");
    let dados = await buscarInformacoes(button.value);
    
    const method = document.createElement("input");
    method.setAttribute("type","hidden");
    method.setAttribute("name","_method");
    method.setAttribute("value","put");
    form.appendChild(method);
 
    form.action = url;
    form.querySelector("#nome").value = dados["curso"].nome
    form.querySelector("#descricao").value = dados["curso"].descricao
    form.querySelector("#horario_inicio").value = dados["curso"].horario_inicio
    form.querySelector("#horario_fim").value = dados["curso"].horario_fim
    form.querySelector("#duracao").value = dados["curso"].duracao
    form.querySelector("#capa").value = dados["curso"].capa
    
}


// modulos
function onDeleteModulo(button){
    const formDelete = document.querySelector("#formDeleteModulo");
    formDelete.action = button.value;
    const input = button.querySelector(".itemValueModulo");
    formDelete.querySelector("#itemModulo").innerText = input.value;
}


async function onUpdateModulo(button,nome,descricao,status,sede_id,curso_id){
    let texto = button.value;
    const form = document.querySelector("#formModulo");
    const url = texto.replace("/edit","");
    let dados = await buscarInformacoes(button.value);
    console.log(dados);
    const method = document.createElement("input");
    method.setAttribute("type","hidden");
    method.setAttribute("name","_method");
    method.setAttribute("value","put");
    form.appendChild(method);
 
    form.action = url;
    form.querySelector("#nome").value = nome;
    form.querySelector("#descricao").value = descricao
    form.querySelectorAll(".statusOptions").forEach( (e) => {
        if(e.value == status){
            e.selected = true;
        }
    });
    form.querySelectorAll(".sedeOptions").forEach( (e) => {
        if(e.value == sede_id){
            e.selected = true;
        }
    });
    
    form.querySelectorAll(".cursoOptions").forEach( (e) => {
        if(e.value == curso_id){
            e.selected = true;
        }
    });

}



function editarDocumento(documento,aluno,url){
    const form = document.querySelector("#formCriacao");
    form.querySelectorAll(".alunosOptions").forEach( (e) => {
        console.log(e.value)
        console.log(aluno)
        
        console.log("-----------")
        if(e.value == aluno){
            e.selected = true;

        }
    });
    form.querySelectorAll(".documentosOptions").forEach( (e) => {
        console.log(e.value)
        console.log(documento)
        console.log("-----------")
        if(e.value == documento){
            e.selected = true;
        }
    });

    form.action = url;
    const method = document.createElement("input");
    method.setAttribute("name","_method");
    method.setAttribute("value","PUT");
    method.setAttribute("type","hidden");
    form.appendChild(method);
}
function deletarDocumento(documento,aluno,url){
    const paragraphExclusao = document.querySelector("#p_exclusao");
    paragraphExclusao.innerText += `o ${documento} do aluno ${aluno}`;
    const form = document.querySelector("#formExclusao");
    form.action=url;

}




// grupos

function editarGrupo(nome,status,user_id,sede_id,url){
const form = document.querySelector("#formCriacao");
    form.querySelector("#nome").value = nome;
    form.querySelectorAll(".usersOptions").forEach( (e) => {
        if(e.value == user_id){
            e.selected = true;

        }
    });
     form.querySelectorAll(".sedesOptions").forEach( (e) => {
        if(e.value == sede_id){
            e.selected = true;

        }
    });
    form.querySelectorAll(".statusOptions").forEach( (e) => {
        if(e.value == status){
            e.selected = true;
        }
    });

    form.action = url;
    const method = document.createElement("input");
    method.setAttribute("name","_method");
    method.setAttribute("value","PUT");
    method.setAttribute("type","hidden");
    form.appendChild(method);   
}

function deletarGrupo(grupo,url,type){
    const paragraphExclusao = document.querySelector("#p_exclusao");
    paragraphExclusao.innerText += ` o ${type} ${grupo} ?`;
    const form = document.querySelector("#formExclusao");
    form.action=url;
}



function deletarMembro(membro,url,user){
    const paragraphExclusao = document.querySelector("#p_exclusao");
    paragraphExclusao.innerText += ` o membro ${membro} ?`;
    const form = document.querySelector("#formExclusao");
    form.querySelector("#user_id").value =  user;
    form.action=url;
}