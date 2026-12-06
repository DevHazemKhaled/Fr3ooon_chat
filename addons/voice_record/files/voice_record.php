<?php if(boomAllow($addons['addons_access']) && ($addons['custom2'] == 1 || $addons['custom3'] == 1)){ ?>
<script data-cfasync="false">
URL = window.URL || window.webkitURL;

$(document).ready(function () {
  let recordingIsActive = false;
  let remainingTime = 0;
  let gumStream;
  let recorder;
  let input;
  let AudioContext = window.AudioContext || window.webkitAudioContext;
  let audioContext;

  function blinkChat() {
    $("#recording_chat")
      .delay(400)
      .fadeTo(300, 0.2)
      .delay(400)
      .fadeTo(300, 1, blinkChat);
  }
  function blinkPrivate() {
    $("#recording_private")
      .delay(400)
      .fadeTo(300, 0.2)
      .delay(400)
      .fadeTo(300, 1, blinkPrivate);
  }

  function voiceRecord(type, recTimer) {
    recorder = undefined;
    const constraints = { audio: true, video: false };

    navigator.mediaDevices
      .getUserMedia(constraints)
      .then((stream) => {
        if (recordingIsActive) return false;
        recordingIsActive = true;
        audioContext = new AudioContext();
        gumStream = stream;
        input = audioContext.createMediaStreamSource(stream);

        recorder = new WebAudioRecorder(input, {
          workerDir: "addons/voice_record/files/",
          encoding: "mp3",
          numChannels: 2,
          onEncoderLoading: (recorder, encoding) => {},
          onEncoderLoaded: (recorder, encoding) => {},
        });

        recorder.onComplete = (recorder, blob) => {
          var formData = new FormData();
          formData.append("file", blob);
          formData.append("token", utk);
          if (type == "private") {
            formData.append("target", $("#get_private").attr("value"));
            formData.append("private", 1);
          }

          var soundfile = URL.createObjectURL(formData.getAll("file")[0]);

          var getFileSound = `<div class="pad_box" style="text-align: center;"><audio style="margin-bottom: 15px;" id="playerd" controls><source src="${soundfile}" id="audio" /></audio><span>
									<button type="button" onclick="sendFileSource();" class="reg_button theme_btn close_modal"><i class="fa fa-floppy-o" aria-hidden="true"></i> ارسال</button></span>
									<span><button onclick="CanFileSource();" class="reg_button close_modal default_btn">إلغاء</button></span></div>`;

          showModal(getFileSound);
          $("#small_modal").css({ display: "flex", "align-items": "center" });
          $(".modal_top_element").attr("onclick", "CanFileSource();");
          sendFileSource = function () {
            $.ajax("addons/voice_record/system/blob_chat.php", {
              method: "POST",
              data: formData,
              processData: false,
              contentType: false,
              success: function (response) {
                if (response == 0) {
                  callSaved(system.error, 3);
                }
                if (response == 1) {
                  callSaved(system.wrongFile, 3);
                }
                if (response == 2) {
                  callSaved(system.cannotContact, 3);
                }
                $("#recording_" + type + "_spin").replaceWith(
                  '<i class="fa fa-microphone" id="record_' + type + '"></i>'
                );
                $("#small_modal").prop("style").removeProperty("align-items");
              },

              error: function () {},
            });
            $(".modal_top_element").removeAttr("onclick", "CanFileSource();");
          };
          CanFileSource = function () {
            $("#recording_" + type + "_spin").replaceWith(
              '<i class="fa fa-microphone" id="record_' + type + '"></i>'
            );
            $(".modal_top_element").removeAttr("onclick", "CanFileSource();");
            $("#small_modal").prop("style").removeProperty("align-items");
          };
        };

        recorder.setOptions({
          timeLimit: recTimer,
          encodeAfterRecord: true,
          mp3: { bitRate: 96 },
        });

        recorder.startRecording();

        if (recTimer !== 0) {
          const time_callback = (_RemainingTime) => {
            $("#" + type + "_counter").html(_RemainingTime);
            if (_RemainingTime === 0 && recordingIsActive) {
              stopRecording(type);
            }
          };
          voiceTimer(recTimer, time_callback);
        }

        $("#record_" + type).replaceWith(
          '<i class="record-circle fa fa-circle" id="recording_' +
            type +
            '"><span id="' +
            type +
            '_counter" class="counter_text"></span></i>'
        );
        if (type == "chat") {
          blinkChat();
        }
        if (type == "private") {
          blinkPrivate();
        }
      })
      .catch((errors) => {
        console.log(errors);
        alert("Please allow microphone access!");
      });
  }
  function stopRecording(type) {
    remainingTime = 0;
    recordingIsActive = false;
    $("#recording_" + type).replaceWith(
      '<i class="fa fa-spinner fa-spin fa-fw" id="recording_' +
        type +
        '_spin"></i>'
    );
    gumStream.getAudioTracks()[0].stop();
    recorder.finishRecording();
  }
  function voiceTimer(seconds, cb) {
    remainingTime = seconds;
    setTimeout(() => {
      cb(remainingTime);
      if (remainingTime > 0) {
        voiceTimer(remainingTime - 1, cb);
      }
    }, 1000);
  }

  $(
    '<div class="input_item main_item base_main"><i class="fa fa-microphone record" id="record_chat"></i></div>'
  ).insertBefore("#main_input_box");
  $(document).on("click", "#record_chat", () => voiceRecord("chat", 60));
  $(document).on("click", "#recording_chat", () => stopRecording("chat"));
  $(
    '<div class="input_item main_item base_main"><i class="fa fa-microphone record" id="record_private"></i>'
  ).insertBefore("#private_input_box");
  $(document).on("click", "#record_private", () => voiceRecord("private", 60));
  $(document).on("click", "#recording_private", () => stopRecording("private"));

  boomAddCss("addons/voice_record/files/voice_record.css");
});

</script>
<script data-cfasync="false" src="addons/voice_record/files/WebAudioRecorder.min.js"></script>
<?php } ?>